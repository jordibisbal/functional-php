<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function j45l\functional\map;
use function iterator_to_array;
use function PHPUnit\Framework\assertEquals;

#[CoversFunction('j45l\functional\map')]
class MapTest extends TestCase
{
    public function testAllMapped(): void
    {
        $mappedTimes = 0;
        $map = function ($item) use (&$mappedTimes) {
            $mappedTimes++;

            return [1 => 'A', 2 => 'B', 3 => 'C'][$item];
        };

        assertEquals(
            ['a' => 'A', 'b' => 'B', 'c' => 'C'],
            iterator_to_array(map(['a' => 1, 'b' => 2, 'c' => 3], $map)),
        );
        assertEquals(3, $mappedTimes);
    }

    public function testMapEmpty(): void
    {
        $mappedTimes = 0;
        $map = function (int $item) use (&$mappedTimes): string {
            $mappedTimes++;

            return [1 => 'A', 2 => 'B', 3 => 'C'][$item];
        };

        assertEquals([], iterator_to_array(map([], $map)));
        assertEquals(0, $mappedTimes);
    }

    public function testLazyEvaluation(): void
    {
        $mappedTimes = 0;
        $map = function (int $item) use (&$mappedTimes): int {
            $mappedTimes++;
            return $item * 2;
        };

        $generator = map([1, 2, 3], $map);

        assertEquals(0, $mappedTimes, 'closure should not run until consumed');

        $generator->current();
        assertEquals(1, $mappedTimes);
    }
}
