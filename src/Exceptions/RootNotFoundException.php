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

namespace Milpa\Exceptions;

/**
 * Thrown when {@see \Milpa\Support\RootResolver} cannot resolve the host application's root directory.
 */
class RootNotFoundException extends \RuntimeException implements MilpaExceptionInterface
{
}
