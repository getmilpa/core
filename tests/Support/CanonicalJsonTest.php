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

use Milpa\Support\CanonicalJson;
use PHPUnit\Framework\TestCase;

final class CanonicalJsonTest extends TestCase
{
    public function testSortsAssociativeKeysWithSortStringRecursivelyAndPreservesLists(): void
    {
        $a = [
            'z' => [3, 1, 2],
            'a' => ['10' => 'ten', '2' => 'two', '01' => 'zero-one', '1' => 'one'],
        ];
        $b = [
            'a' => ['1' => 'one', '01' => 'zero-one', '2' => 'two', '10' => 'ten'],
            'z' => [3, 1, 2],
        ];

        $expected = '{"a":{"01":"zero-one","1":"one","10":"ten","2":"two"},"z":[3,1,2]}';
        self::assertSame($expected, CanonicalJson::encode($a));
        self::assertSame($expected, CanonicalJson::encode($b));
        self::assertSame(CanonicalJson::sha256($a), CanonicalJson::sha256($b));
    }

    public function testDoesNotEscapeSlashesOrUnicode(): void
    {
        self::assertSame(
            '{"path":"a/b","text":"sí"}',
            CanonicalJson::encode(['text' => 'sí', 'path' => 'a/b']),
        );
    }
}
