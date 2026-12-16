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

namespace Milpa\Tests\Support;

use Milpa\Support\SecretFiles;
use PHPUnit\Framework\TestCase;

final class SecretFilesTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = sys_get_temp_dir() . '/milpa-core-secrets-' . bin2hex(random_bytes(4));
        mkdir($this->root, 0o700, true);
    }

    protected function tearDown(): void
    {
        $this->removeTree($this->root);
    }

    public function testClassifiesSecretsAndAllowsTemplates(): void
    {
        self::assertTrue(SecretFiles::isSecret('.env'));
        self::assertTrue(SecretFiles::isSecret('.ENV.LOCAL'));
        self::assertTrue(SecretFiles::isSecret('sub/.milpa/secrets.json'));
        self::assertTrue(SecretFiles::isSecret('auth.json'));
        self::assertFalse(SecretFiles::isSecret('.env.example'));
        self::assertFalse(SecretFiles::isSecret('.env.dist'));
        self::assertFalse(SecretFiles::isSecret('src/App.php'));
    }

    public function testWithheldFromCopyCoversBearerNonBearerEphemeralAndExtra(): void
    {
        self::assertTrue(SecretFiles::withheldFromCopy('.env'));
        self::assertTrue(SecretFiles::withheldFromCopy('var/passkey/sessions.json'));
        self::assertTrue(SecretFiles::withheldFromCopy('storage/confirm-tokens.json'));
        self::assertTrue(SecretFiles::withheldFromCopy('storage/Tokens.json'));
        self::assertTrue(SecretFiles::withheldFromCopy('storage/authorizations/abc.json'));
        self::assertTrue(SecretFiles::withheldFromCopy('storage/standing/book.jsonl', ['storage/standing/book.jsonl']));
        self::assertFalse(SecretFiles::withheldFromCopy('src/App.php'));
    }

    public function testSecretInodesCoverHardlinksToBearerAndAuthorityStores(): void
    {
        mkdir($this->root . '/var/passkey', 0o700, true);
        mkdir($this->root . '/storage', 0o700, true);
        mkdir($this->root . '/src', 0o700, true);

        $passkeyFile = $this->root . '/var/passkey/sessions.json';
        $confirmFile = $this->root . '/storage/confirm-tokens.json';
        $tokensFile = $this->root . '/storage/tokens.json';
        file_put_contents($passkeyFile, '{}');
        file_put_contents($confirmFile, '{}');
        file_put_contents($tokensFile, '{}');

        $hardlink = $this->root . '/src/innocent.php';
        link($passkeyFile, $hardlink);
        $st = stat($hardlink);
        self::assertIsArray($st);

        $inodes = SecretFiles::secretInodes($this->root);
        self::assertTrue(SecretFiles::identityInSet($inodes, (int) $st['dev'], (int) $st['ino']));
        self::assertFalse(SecretFiles::identityInSet($inodes, (int) $st['dev'] + 999, (int) $st['ino']));

        $existing = SecretFiles::existingUnder($this->root);
        self::assertContains($passkeyFile, $existing);
        self::assertContains($confirmFile, $existing);
        self::assertContains($tokensFile, $existing);
    }

    private function removeTree(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $dir . '/' . $entry;
            is_dir($path) ? $this->removeTree($path) : unlink($path);
        }
        rmdir($dir);
    }
}
