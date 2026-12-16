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

namespace Milpa\Attributes;

use Attribute;

/**
 * Marks a class as a service to be auto-registered in the DI container.
 *
 * @deprecated Since 0.16.0 (greenhouse decisions/0650): no Milpa runtime scans `#[RegisterService]`;
 *             register services explicitly inside `PluginInterface::register()` using
 *             {@see \Milpa\Interfaces\Di\DIContainerInterface::registerService()}.
 *
 * @package Milpa\Attributes
 */
#[Attribute(Attribute::TARGET_CLASS)]
class RegisterService
{
    /**
     * @param string|null              $id           Service identifier (defaults to the class name)
     * @param array<int, class-string> $dependencies Dependency class names for constructor injection
     * @param string|null              $factory      Static factory method name if custom instantiation is needed
     */
    public function __construct(
        public readonly ?string $id = null,
        public readonly array $dependencies = [],
        public readonly ?string $factory = null
    ) {
    }
}
