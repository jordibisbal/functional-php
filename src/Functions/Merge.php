<?php

declare(strict_types=1);

namespace j45l\functional;

use Generator;

use function array_merge as arrayMerge;
use function is_array as isArray;
use function is_int as isInt;
use function iterator_to_array as iteratorToArray;

/**
 * Lazy equivalent of {@see array_merge()}: integer keys are re-indexed sequentially,
 * string keys preserved (later items override earlier ones once materialised).
 *
 * @param iterable<mixed> ...$collections
 * @return Generator<int|string, mixed>
 */
function merge(iterable ...$collections): Generator
{
    $nextInt = 0;

    foreach ($collections as $collection) {
        foreach ($collection as $key => $value) {
                yield isInt($key) ? $nextInt++ : $key => $value;
        }
    }
}

/**
 * Eager (`array`-returning) sibling of {@see merge()}. Uses native `array_merge` for full speed.
 *
 * @param iterable<mixed> ...$collections
 * @return array<int|string, mixed>
 */
function mergeArray(iterable ...$collections): array
{
    $materialised = [];
    foreach ($collections as $collection) {
        $materialised[] = isArray($collection) ? $collection : iteratorToArray($collection);
    }
    return arrayMerge(...$materialised);
}
