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

use Milpa\Attributes\PluginMetadata;
use Milpa\Interfaces\Di\DIContainerInterface;
use Milpa\Interfaces\Plugin\PluginInterface;
use Milpa\Support\AbstractPlugin;
use PHPUnit\Framework\TestCase;

final class AbstractPluginTest extends TestCase
{
    public function testProvidesContainerAndDefaultNoOpLifecycleHooks(): void
    {
        $container = $this->createStub(DIContainerInterface::class);

        $plugin = new #[PluginMetadata(version: '0.1.0', author: 'Test', site: 'https://example.com', name: 'LeanPlugin', type: 'Service', provides: ['demo.capability'], )] class ($container) extends AbstractPlugin {
            public bool $booted = false;

            public function boot(): void
            {
                $this->booted = $this->container instanceof DIContainerInterface;
            }
        };

        self::assertInstanceOf(PluginInterface::class, $plugin);
        $plugin->install();
        $plugin->enable();
        $plugin->boot();
        $plugin->disable();
        $plugin->uninstall();

        self::assertTrue($plugin->booted);
    }

    public function testDefaultBootIsANoOp(): void
    {
        $container = $this->createStub(DIContainerInterface::class);

        $plugin = new class ($container) extends AbstractPlugin {
        };

        $plugin->boot();
        self::assertInstanceOf(PluginInterface::class, $plugin);
    }
}
