<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;

/**
 * Lazy: applies $function to each element, yielding (key, transformed value) pairs.
 *
 * @template T
 * @template T2
 * @param iterable<T> $collection Collection
 * @param Closure(T $value, int|string $key, iterable<T> $collection): T2 $function
 * @return Generator<int|string, T2>
 */
function map(iterable $collection, Closure $function): Generator
{
    foreach ($collection as $key => $value) {
        yield $key => $function($value, $key, $collection);
    }
}

/**
 * Eager (`array`-returning) sibling of {@see map()}.
 *
 * @template T
 * @template T2
 * @param iterable<T> $collection
 * @param Closure(T $value, int|string $key, iterable<T> $collection): T2 $function
 * @return array<int|string, T2>
 */
function mapArray(iterable $collection, Closure $function): array
{
    $result = [];
    foreach ($collection as $key => $value) {
        $result[$key] = $function($value, $key, $collection);
    }
    return $result;
}
