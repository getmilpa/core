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

use Composer\InstalledVersions;
use Milpa\Exceptions\RootNotFoundException;

/**
 * Resolves the Milpa host application's filesystem root — the directory holding its
 * `composer.json`, `config/`, and plugins.
 *
 * Single canonical implementation shared across the Milpa family (greenhouse decisions/0650):
 *   1. Explicit root passed to the constructor (host wiring or test fixture always wins).
 *   2. `Composer\InstalledVersions::getRootPackage()['install_path']`.
 *   3. Ancestor walk from `getcwd()` to the nearest `composer.json`.
 *
 * Throws {@see RootNotFoundException} when none of the three resolves.
 */
final class RootResolver
{
    /** @var ?\Closure(): ?string */
    private readonly ?\Closure $composerRoot;

    /** @var ?\Closure(): ?string */
    private readonly ?\Closure $cwd;

    /**
     * @param ?string              $explicitRoot Explicit host root directory (tier 1).
     * @param ?callable(): ?string $composerRoot Optional override for Composer root resolution (tier 2).
     * @param ?callable(): ?string $cwd          Optional override for working directory lookup (tier 3).
     */
    public function __construct(
        private readonly ?string $explicitRoot = null,
        ?callable $composerRoot = null,
        ?callable $cwd = null,
    ) {
        $this->composerRoot = $composerRoot !== null ? $composerRoot(...) : null;
        $this->cwd = $cwd !== null ? $cwd(...) : null;
    }

    /**
     * Resolves the host application's root directory per the three-tier order above.
     *
     * @throws RootNotFoundException When no real host root can be resolved.
     */
    public function resolve(): string
    {
        if ($this->explicitRoot !== null) {
            return $this->realOrFail($this->explicitRoot, 'explicit root');
        }

        $viaComposer = $this->fromInstalledVersions();
        if ($viaComposer !== null) {
            return $viaComposer;
        }

        $viaWalk = $this->fromCwdWalk();
        if ($viaWalk !== null) {
            return $viaWalk;
        }

        $current = $this->currentDir();
        throw new RootNotFoundException(
            'Could not resolve the Milpa host application root: no explicit root was given, '
            . 'Composer\\InstalledVersions is unavailable or reports no root package install_path, '
            . 'and no composer.json was found walking up from ' . ($current ?? '(unknown cwd)'),
        );
    }

    private function fromInstalledVersions(): ?string
    {
        if ($this->composerRoot !== null) {
            $root = ($this->composerRoot)();
        } elseif (class_exists(InstalledVersions::class)) {
            $root = InstalledVersions::getRootPackage()['install_path'];
        } else {
            return null;
        }

        if ($root === null || $root === '') {
            return null;
        }

        $real = realpath($root);

        return $real !== false ? $real : null;
    }

    private function fromCwdWalk(): ?string
    {
        $dir = $this->currentDir();
        if ($dir === null) {
            return null;
        }

        while (true) {
            if (is_file($dir . '/composer.json')) {
                return $dir;
            }
            $parent = \dirname($dir);
            if ($parent === $dir) {
                return null;
            }
            $dir = $parent;
        }
    }

    private function currentDir(): ?string
    {
        if ($this->cwd !== null) {
            return ($this->cwd)();
        }

        $dir = getcwd();

        return $dir !== false ? $dir : null;
    }

    private function realOrFail(string $path, string $source): string
    {
        $real = realpath($path);
        if ($real === false || !is_dir($real)) {
            throw new RootNotFoundException("{$source} '{$path}' does not resolve to a real directory");
        }

        return $real;
    }
}
