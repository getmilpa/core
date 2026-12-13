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

    public function boot(): void
    {
    }

    public function install(): void
    {
    }

    public function uninstall(): void
    {
    }

    public function enable(): void
    {
    }

    public function disable(): void
    {
    }
}
