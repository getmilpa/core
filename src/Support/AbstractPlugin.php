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

use Milpa\Interfaces\Di\DIContainerInterface;
use Milpa\Interfaces\Plugin\PluginInterface;

/**
 * Lean base class for {@see PluginInterface} plugins.
 *
 * Holds the injected {@see DIContainerInterface} as a `protected readonly` property and provides
 * default no-op lifecycle hooks so plugin classes only declare the methods they actually own —
 * typically `boot()`, `operations()`, or `routes()` — instead of repeating empty boilerplate stubs
 * (greenhouse decisions/0648).
 */
abstract class AbstractPlugin implements PluginInterface
{
    public function __construct(
        protected readonly DIContainerInterface $container,
    ) {
    }

    /** Boots the plugin; override to register services, repositories, or listeners. */
    public function boot(): void
    {
    }

    /** One-time installation hook; override when the plugin owns setup state. */
    public function install(): void
    {
    }

    /** One-time teardown hook; override to reverse {@see install()}. */
    public function uninstall(): void
    {
    }

    /** Activation hook; override when enabling the plugin performs work. */
    public function enable(): void
    {
    }

    /** Deactivation hook; override when disabling the plugin performs work. */
    public function disable(): void
    {
    }
}
