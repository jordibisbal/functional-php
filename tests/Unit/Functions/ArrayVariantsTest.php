<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function j45l\functional\flatMapArray;
use function j45l\functional\fromArray;
use function j45l\functional\mapArray;
use function j45l\functional\mergeArray;
use function j45l\functional\pluckArray;
use function j45l\functional\reindexArray;
use function j45l\functional\rejectArray;
use function j45l\functional\selectArray;
use function j45l\functional\tailArray;
use function j45l\functional\unindexArray;
use function j45l\functional\upToArray;

/**
 * Smoke tests for the native array-returning siblings.
 *
 * Behavioural equivalence with the lazy versions is covered by each lazy
 * function's own test suite; here we confirm the eager API surface returns
 * actual arrays with the expected content (no Generator overhead, no
 * iterator_to_array at the call site).
 */
#[CoversFunction('j45l\functional\mapArray')]
#[CoversFunction('j45l\functional\selectArray')]
#[CoversFunction('j45l\functional\rejectArray')]
#[CoversFunction('j45l\functional\flatMapArray')]
#[CoversFunction('j45l\functional\pluckArray')]
#[CoversFunction('j45l\functional\reindexArray')]
#[CoversFunction('j45l\functional\fromArray')]
#[CoversFunction('j45l\functional\upToArray')]
#[CoversFunction('j45l\functional\tailArray')]
#[CoversFunction('j45l\functional\unindexArray')]
#[CoversFunction('j45l\functional\mergeArray')]
final class ArrayVariantsTest extends TestCase
{
    public function testMapArray(): void
    {
        self::assertSame(['a' => 2, 'b' => 4], mapArray(['a' => 1, 'b' => 2], fn ($v) => $v * 2));
    }

    public function testSelectArray(): void
    {
        self::assertSame([1 => 'b'], selectArray(['a', 'b', 'c'], fn ($v) => $v === 'b'));
    }

    public function testSelectArrayWithDefaultPredicateKeepsTruthy(): void
    {
        self::assertSame([0 => 1, 2 => 3], selectArray([1, 0, 3, 0]));
    }

    public function testRejectArray(): void
    {
        self::assertSame([0 => 'a', 2 => 'c'], rejectArray(['a', 'b', 'c'], fn ($v) => $v === 'b'));
    }

    public function testRejectArrayWithDefaultPredicateRejectsTruthy(): void
    {
        self::assertSame([1 => 0, 3 => 0], rejectArray([1, 0, 3, 0]));
    }

    public function testFlatMapArray(): void
    {
        self::assertSame(['a', 'A', 'b', 'B'], flatMapArray(['a', 'b'], fn ($v) => [$v, strtoupper($v)]));
    }

    public function testPluckArray(): void
    {
        self::assertSame(['x', 'y'], pluckArray([['k' => 'x'], ['k' => 'y']], 'k'));
    }

    public function testReindexArray(): void
    {
        self::assertSame(['A' => 1, 'B' => 2], reindexArray(['a' => 1, 'b' => 2], fn ($k) => strtoupper((string) $k)));
    }

    public function testFromArray(): void
    {
        self::assertSame([2 => 'c', 3 => 'd'], fromArray(['a', 'b', 'c', 'd'], fn ($v) => $v === 'c'));
    }

    public function testFromArrayWithDefaultPredicateStartsAtFirstTruthy(): void
    {
        self::assertSame([1 => 1, 2 => 2], fromArray([0, 1, 2]));
    }

    public function testUpToArray(): void
    {
        self::assertSame(['a', 'b', 'c'], upToArray(['a', 'b', 'c', 'd'], fn ($v) => $v === 'c'));
    }

    public function testUpToArrayWithDefaultPredicateStopsAtFirstTruthy(): void
    {
        self::assertSame([0 => 0, 1 => 1], upToArray([0, 1, 2]));
    }

    public function testTailArray(): void
    {
        self::assertSame([1 => 2, 2 => 3], tailArray([1, 2, 3]));
    }

    public function testTailArrayWithPredicate(): void
    {
        self::assertSame([3 => 4], tailArray([1, 2, 3, 4], fn ($v) => $v > 2));
    }

    public function testUnindexArray(): void
    {
        self::assertSame([1, 2, 3], unindexArray(['a' => 1, 'b' => 2, 'c' => 3]));
    }

    public function testMergeArray(): void
    {
        self::assertSame([1, 2, 3, 4], mergeArray([1, 2], [3, 4]));
    }

    public function testMergeArrayPreservesStringKeysWithLaterWinning(): void
    {
        self::assertSame(['a' => 2, 'b' => 3], mergeArray(['a' => 1, 'b' => 2], ['a' => 2, 'b' => 3]));
    }
}
