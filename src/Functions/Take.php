<?php

declare(strict_types=1);

namespace j45l\functional;

use Generator;

/**
 * Lazy: yields the first $n elements from $collection, preserving keys.
 *
 * Short-circuits the input — if $collection is a generator, iteration stops
 * after $count elements without consuming the rest.
 *
 * If $count <= 0, yields nothing. If $count is larger than the collection, yields
 * all available elements.
 *
 * @template T
 *
 * @param iterable<T> $collection
 *
 * @return Generator<int|string, T>
 */
function take(iterable $collection, int $count): Generator
{
    if ($count <= 0) {
        return;
    }

    $taken = 0;
    foreach ($collection as $key => $value) {
        yield $key => $value;

        if (++$taken >= $count) {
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
function takeArray(iterable $collection, int $count): array
{
    if ($count <= 0) {
        return [];
    }

    $result = [];
    $taken = 0;
    foreach ($collection as $key => $value) {
        $result[$key] = $value;

        if (++$taken >= $count) {
            return $result;
        }
    }

    return $result;
}
