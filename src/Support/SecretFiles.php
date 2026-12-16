<?php

/**
 * This file is part of Milpa Core — the framework-agnostic core of the Milpa PHP framework.
 *
 * (c) Rodrigo Vicente - TeamX Agency — https://teamx.agency <hola@teamx.agency>
 *
 * @license Apache-2.0
 *
 * @link    https://github.com/getmilpa/core
 */

declare(strict_types=1);

namespace Milpa\Support;

/**
 * Canonical rules for files in a Milpa house that hold secrets, raw bearer credentials,
 * authority ledgers, or ephemeral authorization tokens (greenhouse decisions/0618, 0625, 0650).
 *
 * Living here in `milpa/core` guarantees that every package (runtime copiers, confinement masks,
 * devtools source readers, and host doctors) enforces the exact same protection boundary —
 * including device+inode checks against hardlinks to bearer stores and authority ledgers.
 */
final class SecretFiles
{
    /** Secret envelope and Composer credentials, matched by path tail at any depth. */
    public const PATHS = ['.milpa/secrets.json', 'auth.json'];

    /** Stores keeping raw bearer credentials under `var/` or `storage/`. */
    public const BEARER_CREDENTIAL_STORES = ['var/passkey/sessions.json', 'storage/confirm-tokens.json'];

    /** Authority and session state books withheld from copies and confined processes. */
    public const NON_BEARER_STATE = [
        'storage/identity/enrollments.json',
        'storage/identity/invitations.json',
        'storage/tokens.json',
        'storage/capabilities/declarations.json',
        'var/agent-sessions.jsonl',
    ];

    /** Ephemeral signed-authorization directories excluded from copies and freshness checks. */
    public const EPHEMERAL_DIRS = ['storage/authorizations'];

    /** Copy roots under a house that may also contain mirrored files. */
    public const COPY_GLOBS = ['var/trials/*/copy', 'var/exercises/*/copy', 'var/boot-candidates/*'];

    /** `.env*` placeholder templates that are committed, not secrets. */
    private const TEMPLATES = ['.env.example', '.env.dist', '.env.template', '.env.sample'];

    /** Top-level directories skipped when scanning the house tree for `.env*`/tail secrets. */
    private const SKIP = ['var', 'vendor', '.git', 'node_modules'];

    /**
     * Whether `$relative` names a file that holds secrets (`.env*` excluding templates,
     * `.milpa/secrets.json`, or `auth.json` at any depth, case-insensitively).
     */
    public static function isSecret(string $relative): bool
    {
        $low = self::fold($relative);
        $base = basename($low);
        if (str_starts_with($base, '.env') && !\in_array($base, self::TEMPLATES, true)) {
            return true;
        }
        foreach (self::PATHS as $tail) {
            if ($low === $tail || str_ends_with($low, '/' . $tail)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether `$relative` must be excluded from any copy of a house (trials, exercises, boot candidates).
     *
     * @param list<string> $extraProtected Additional house-relative paths (e.g. standing ledger files).
     */
    public static function withheldFromCopy(string $relative, array $extraProtected = []): bool
    {
        $folded = rtrim(self::fold($relative), '/');
        foreach (self::EPHEMERAL_DIRS as $dir) {
            if ($folded === $dir || str_starts_with($folded, $dir . '/')) {
                return true;
            }
        }

        return self::isSecret($relative) || self::names(
            [...self::BEARER_CREDENTIAL_STORES, ...self::NON_BEARER_STATE, ...$extraProtected],
            $relative,
        );
    }

    /**
     * Whether `$relative` matches any path in `$paths` after case-folding and separator normalization.
     *
     * @param list<string> $paths
     */
    public static function names(array $paths, string $relative): bool
    {
        $relative = self::fold($relative);
        foreach ($paths as $path) {
            if (self::fold($path) === $relative) {
                return true;
            }
        }

        return false;
    }

    /**
     * All house-relative paths withheld from copies under `$root`.
     *
     * @param list<string> $extraProtected Additional house-relative paths to withhold.
     *
     * @return list<string>
     */
    public static function withheldUnder(string $root, array $extraProtected = []): array
    {
        return array_values(array_unique([
            ...self::under($root),
            ...self::BEARER_CREDENTIAL_STORES,
            ...self::NON_BEARER_STATE,
            ...$extraProtected,
            ...self::EPHEMERAL_DIRS,
        ]));
    }

    /**
     * Relative paths of every secret file currently existing under `$root` (outside `var/`/`vendor/`).
     *
     * @return list<string>
     */
    public static function under(string $root): array
    {
        return self::scan($root, '');
    }

    /**
     * Absolute paths of every secret file, bearer store, and authority ledger existing under `$root`
     * and its trial/exercise/boot-candidate copy roots.
     *
     * @param list<string> $extraProtected Additional house-relative paths to include when present.
     *
     * @return list<string>
     */
    public static function existingUnder(string $root, array $extraProtected = []): array
    {
        $paths = array_map(static fn (string $rel): string => $root . '/' . $rel, self::under($root));
        $bases = [$root];
        foreach (self::COPY_GLOBS as $glob) {
            foreach (glob($root . '/' . $glob) ?: [] as $copy) {
                $bases[] = $copy;
            }
        }

        $namedStores = [...self::BEARER_CREDENTIAL_STORES, ...self::NON_BEARER_STATE, ...$extraProtected];
        foreach ($bases as $base) {
            if (!is_dir($base)) {
                continue;
            }
            if ($base !== $root) {
                foreach (self::scan($base, '') as $rel) {
                    $paths[] = $base . '/' . $rel;
                }
            }
            foreach ($namedStores as $store) {
                $path = $base . '/' . $store;
                if (is_file($path) && !is_link($path)) {
                    $paths[] = $path;
                }
            }
        }

        $paths = array_values(array_unique($paths));
        sort($paths);

        return $paths;
    }

    /**
     * Trial IDs under `$root` whose copy still contains a secret file.
     *
     * @return list<string>
     */
    public static function trialsHoldingASecret(string $root): array
    {
        $holding = [];
        foreach (glob($root . '/var/trials/*/copy', \GLOB_ONLYDIR) ?: [] as $copy) {
            if (self::scan($copy, '') !== []) {
                $holding[] = basename(\dirname($copy));
            }
        }
        sort($holding);

        return $holding;
    }

    /**
     * Device + inode pairs for every existing secret file, bearer store, and authority ledger under `$root`
     * and its copy roots, used to detect hardlinks under innocent filenames.
     *
     * @param list<string> $extraProtected Additional house-relative paths to include.
     *
     * @return list<array{0: int, 1: int}>
     */
    public static function secretInodes(string $root, array $extraProtected = []): array
    {
        $rootReal = realpath($root);
        if ($rootReal === false) {
            return [];
        }

        $bases = [$rootReal];
        foreach (self::COPY_GLOBS as $glob) {
            foreach (glob($rootReal . '/' . $glob, \GLOB_ONLYDIR) ?: [] as $copy) {
                $bases[] = $copy;
            }
        }

        $inodes = [];
        $fixed = [...self::PATHS, ...self::BEARER_CREDENTIAL_STORES, ...self::NON_BEARER_STATE, ...$extraProtected];
        foreach ($bases as $base) {
            foreach (scandir($base) ?: [] as $entry) {
                if ($entry !== '.' && $entry !== '..' && self::isSecret($entry)) {
                    self::addInode($inodes, $base . '/' . $entry);
                }
            }
            foreach ($fixed as $rel) {
                self::addInode($inodes, $base . '/' . $rel);
            }
        }

        return $inodes;
    }

    /**
     * Whether `(dev, ino)` appears in the given inode set.
     *
     * @param list<array{0: int, 1: int}> $inodes
     */
    public static function identityInSet(array $inodes, int $dev, int $ino): bool
    {
        foreach ($inodes as [$edev, $eino]) {
            if ($edev === $dev && $eino === $ino) {
                return true;
            }
        }

        return false;
    }

    private static function fold(string $path): string
    {
        return strtolower(str_replace('\\', '/', $path));
    }

    /**
     * @param list<array{0: int, 1: int}> $inodes
     */
    private static function addInode(array &$inodes, string $path): void
    {
        $st = @stat($path);
        if ($st !== false) {
            $inodes[] = [$st['dev'], $st['ino']];
        }
    }

    /**
     * @return list<string>
     */
    private static function scan(string $dir, string $prefix): array
    {
        $found = [];
        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..' || ($prefix === '' && \in_array($entry, self::SKIP, true))) {
                continue;
            }
            $rel = $prefix === '' ? $entry : $prefix . '/' . $entry;
            $full = $dir . '/' . $entry;
            if (is_link($full)) {
                continue;
            }
            if (is_dir($full)) {
                $found = [...$found, ...self::scan($full, $rel)];
            } elseif (is_file($full) && self::isSecret($rel)) {
                $found[] = $rel;
            }
        }

        return $found;
    }
}
