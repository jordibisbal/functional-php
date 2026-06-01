<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function j45l\functional\reduceRight;
use function j45l\functional\yieldIterable;

#[CoversFunction('j45l\functional\reduceRight')]
class ReduceRightTest extends TestCase
{
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function testReducesRight(): void
    {
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
        $concat = static function ($initial, $value, $index, $collection): string {
            return $initial . $value;
        };

        self::assertEquals(':CBA', reduceRight(['A', 'B', 'C'], $concat, ':'));
    }

    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function testReducesIndexed(): void
    {
        $concat = static function ($initial, $value, $index, $collection): string {
            return $initial . $index;
        };

        self::assertEquals(':γβ⍺', reduceRight(['⍺' => 'A', 'β' => 'B', 'γ' => 'C'], $concat, ':'));
    }

    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function testReducesRightOnGenerator(): void
    {
        $concat = static function ($initial, $value, $index, $collection): string {
            return $initial . $value;
        };

        self::assertEquals(':CBA', reduceRight(yieldIterable(['A', 'B', 'C']), $concat, ':'));
    }

    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function testReducesIndexedOnGenerator(): void
    {
        $concat = static function ($initial, $value, $index, $collection): string {
            return $initial . $index;
        };

        self::assertEquals(
            ':γβ⍺',
            reduceRight(yieldIterable(['⍺' => 'A', 'β' => 'B', 'γ' => 'C']), $concat, ':')
        );
    }
}
