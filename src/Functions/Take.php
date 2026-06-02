<?php

declare(strict_types=1);

namespace j45l\functional;

use Generator;

/**
 * Lazy: yields the first $n elements from $collection, preserving keys.
 *
 * Short-circuits the input — if $collection is a generator, iteration stops
 * after $n elements without consuming the rest.
 *
 * If $n <= 0, yields nothing. If $n is larger than the collection, yields
 * all available elements.
 *
 * @template T
 *
 * @param iterable<T> $collection
 *
 * @return Generator<int|string, T>
 */
function take(iterable $collection, int $n): Generator
{
    if ($n <= 0) {
        return;
    }

    $taken = 0;
    foreach ($collection as $key => $value) {
        yield $key => $value;

        if (++$taken >= $n) {
            return;
        }
    }
}

/**
 * Eager (`array`-returning) sibling of {@see take()}.
 *
 * @template T
 * @param iterable<T> $collection
 * @return array<int|string, T>
 */
function takeArray(iterable $collection, int $n): array
{
    if ($n <= 0) {
        return [];
    }

    $result = [];
    $taken = 0;
    foreach ($collection as $key => $value) {
        $result[$key] = $value;

        if (++$taken >= $n) {
            return $result;
        }
    }

    return $result;
}
