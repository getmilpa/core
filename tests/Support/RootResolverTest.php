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

use Milpa\Exceptions\RootNotFoundException;
use Milpa\Support\RootResolver;
use PHPUnit\Framework\TestCase;

final class RootResolverTest extends TestCase
{
    public function testResolvesExplicitRootDirectory(): void
    {
        $dir = sys_get_temp_dir() . '/milpa-core-root-' . bin2hex(random_bytes(4));
        mkdir($dir, 0o700, true);
        try {
            self::assertSame(realpath($dir), (new RootResolver($dir))->resolve());
        } finally {
            rmdir($dir);
        }
    }

    public function testThrowsWhenExplicitRootDoesNotExist(): void
    {
        $this->expectException(RootNotFoundException::class);
        (new RootResolver('/nonexistent-milpa-root-' . bin2hex(random_bytes(4))))->resolve();
    }

    public function testDefaultResolverResolvesCurrentPackageRoot(): void
    {
        $resolved = (new RootResolver())->resolve();
        self::assertFileExists($resolved . '/composer.json');
    }

    public function testWalksUpFromCwdWhenComposerRootIsUnavailable(): void
    {
        $base = sys_get_temp_dir() . '/milpa-core-walk-' . bin2hex(random_bytes(4));
        $nested = $base . '/src/Sub';
        mkdir($nested, 0o700, true);
        file_put_contents($base . '/composer.json', '{}');

        try {
            $resolver = new RootResolver(
                explicitRoot: null,
                composerRoot: static fn (): ?string => '',
                cwd: static fn (): string => $nested,
            );
            self::assertSame($base, $resolver->resolve());
        } finally {
            unlink($base . '/composer.json');
            rmdir($nested);
            rmdir($base . '/src');
            rmdir($base);
        }
    }

    public function testThrowsWhenAllThreeResolutionTiersFail(): void
    {
        $this->expectException(RootNotFoundException::class);
        $resolver = new RootResolver(
            explicitRoot: null,
            composerRoot: static fn (): ?string => null,
            cwd: static fn (): ?string => null,
        );
        $resolver->resolve();
    }

    public function testThrowsWhenCwdWalkReachesFilesystemRootWithoutComposerJson(): void
    {
        $this->expectException(RootNotFoundException::class);
        $resolver = new RootResolver(
            explicitRoot: null,
            composerRoot: static fn (): ?string => null,
            cwd: static fn (): string => '/',
        );
        $resolver->resolve();
    }
}
