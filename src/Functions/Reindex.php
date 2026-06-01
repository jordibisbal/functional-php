<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;

/**
 * Lazy: yields each value under a new key produced by $function.
 *
 * @template T
 * @param iterable<T> $collection
 * @param Closure((int|string) $key, T $value, iterable<T> $collection): (int|string) $function
 * @return Generator<int|string, T>
 */
function reindex(iterable $collection, Closure $function): Generator
{
    foreach ($collection as $key => $value) {
        yield $function($key, $value, $collection) => $value;
    }
}

/**
 * Eager (`array`-returning) sibling of {@see reindex()}.
 *
 * @template T
 * @param iterable<T> $collection
 * @param Closure((int|string) $key, T $value, iterable<T> $collection): (int|string) $function
 * @return array<int|string, T>
 */
function reindexArray(iterable $collection, Closure $function): array
{
    $result = [];
    foreach ($collection as $key => $value) {
        $result[$function($key, $value, $collection)] = $value;
    }
    return $result;
}
