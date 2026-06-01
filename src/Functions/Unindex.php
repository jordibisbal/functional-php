<?php

declare(strict_types=1);

namespace j45l\functional;

use Generator;

use function array_values as arrayValues;
use function is_array as isArray;
use function iterator_to_array as iteratorToArray;

/**
 * Lazy: yields values with sequential integer keys starting at 0.
 *
 * @template T
 * @param iterable<T> $collection
 * @return Generator<int, T>
 */
function unindex(iterable $collection): Generator
{
    $index = 0;
    foreach ($collection as $value) {
        yield $index++ => $value;
    }
}

/**
 * Eager (`array`-returning) sibling of {@see unindex()}. Uses native `array_values` for speed.
 *
 * @template T
 * @param iterable<T> $collection
 * @return array<int, T>
 */
function unindexArray(iterable $collection): array
{
    return arrayValues(isArray($collection) ? $collection : iteratorToArray($collection));
}
