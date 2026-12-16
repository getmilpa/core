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
 * Deterministic canonical JSON normalization and encoding (greenhouse decisions/0650).
 *
 * Always sorts associative (non-list) arrays recursively with {@see \SORT_STRING} instead of PHP's
 * default `SORT_REGULAR` — preventing ambiguous comparisons between numeric-looking string keys
 * (e.g. `'01'` vs `'1'`) across HMAC signatures, authorization digests, and append-only ledgers.
 */
final class CanonicalJson
{
    /**
     * Recursively normalizes associative arrays by sorting keys with `SORT_STRING`.
     * Sequential lists (`array_is_list`) keep their exact element order.
     */
    public static function normalize(mixed $value): mixed
    {
        if (!\is_array($value)) {
            return $value;
        }

        if (array_is_list($value)) {
            return array_map(static fn (mixed $item): mixed => self::normalize($item), $value);
        }

        ksort($value, \SORT_STRING);
        foreach ($value as $key => $item) {
            $value[$key] = self::normalize($item);
        }

        return $value;
    }

    /**
     * Encodes `$value` as deterministic UTF-8 JSON with unescaped slashes and Unicode.
     *
     * @throws \JsonException When `$value` cannot be encoded as JSON.
     */
    public static function encode(mixed $value): string
    {
        return json_encode(
            self::normalize($value),
            \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_THROW_ON_ERROR,
        );
    }

    /**
     * Returns the lowercase hex SHA-256 digest of {@see encode()}.
     *
     * @throws \JsonException When `$value` cannot be encoded as JSON.
     */
    public static function sha256(mixed $value): string
    {
        return hash('sha256', self::encode($value));
    }
}
