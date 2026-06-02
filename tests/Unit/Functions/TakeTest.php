<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use ArrayIterator;
use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function iterator_to_array;
use function j45l\functional\take;
use function j45l\functional\takeArray;

#[CoversFunction('j45l\functional\take')]
#[CoversFunction('j45l\functional\takeArray')]
final class TakeTest extends TestCase
{
    public function testTakeYieldsFirstNElements(): void
    {
        self::assertSame([1, 2, 3], iterator_to_array(take([1, 2, 3, 4, 5], 3)));
    }

    public function testTakePreservesKeys(): void
    {
        self::assertSame(['a' => 1, 'b' => 2], iterator_to_array(take(['a' => 1, 'b' => 2, 'c' => 3], 2)));
    }

    public function testTakeMoreThanAvailableYieldsAll(): void
    {
        self::assertSame([1, 2], iterator_to_array(take([1, 2], 10)));
    }

    public function testTakeZeroYieldsNothing(): void
    {
        self::assertSame([], iterator_to_array(take([1, 2, 3], 0)));
    }

    public function testTakeNegativeYieldsNothing(): void
    {
        self::assertSame([], iterator_to_array(take([1, 2, 3], -1)));
    }

    public function testTakeFromIterator(): void
    {
        self::assertSame([1, 2], iterator_to_array(take(new ArrayIterator([1, 2, 3, 4]), 2)));
    }

    public function testTakeShortCircuitsTheInput(): void
    {
        $consumed = 0;
        $producer = function () use (&$consumed): \Generator {
            while (true) {
                $consumed++;
                yield $consumed;
            }
        };

        self::assertSame([1, 2, 3], iterator_to_array(take($producer(), 3)));
        self::assertSame(3, $consumed, 'producer should only run for the items taken');
    }

    public function testTakeArrayReturnsActualArray(): void
    {
        self::assertSame([1, 2, 3], takeArray([1, 2, 3, 4, 5], 3));
    }

    public function testTakeArrayPreservesKeys(): void
    {
        self::assertSame(['a' => 1, 'b' => 2], takeArray(['a' => 1, 'b' => 2, 'c' => 3], 2));
    }

    public function testTakeArrayZeroReturnsEmpty(): void
    {
        self::assertSame([], takeArray([1, 2, 3], 0));
    }

    public function testTakeArrayNegativeReturnsEmpty(): void
    {
        self::assertSame([], takeArray([1, 2, 3], -1));
    }

    public function testTakeArrayMoreThanAvailableReturnsAll(): void
    {
        self::assertSame([1, 2], takeArray([1, 2], 10));
    }

    public function testTakeArrayFromIterator(): void
    {
        self::assertSame([1, 2], takeArray(new ArrayIterator([1, 2, 3, 4]), 2));
    }
}
