<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;
use Traversable;

use function is_iterable as isIterable;
use function is_null as isNull;

/**
 * Lazy: applies $function to each element and yields the flattened results.
 *
 * @template T
 * @template T2
 * @param iterable<T> $collection
 * @param Closure(T $value, int|string $key, iterable<T> $icollection): (Traversable<T2>|array<T2>|T2|null) $function
 * @return Generator<int, T2>
 */
function flatMap(iterable $collection, Closure $function): Generator
{
    foreach ($collection as $key => $value) {
        $result = $function($value, $key, $collection);

        if (isIterable($result)) {
            foreach ($result as $item) {
                yield $item;
            }
        } elseif (!isNull($result)) {
            yield $result;
        }
    }
}

/**
 * Eager (`array`-returning) sibling of {@see flatMap()}.
 *
 * @template T
 * @template T2
 * @param iterable<T> $collection
 * @param Closure(T $value, int|string $key, iterable<T> $icollection): (Traversable<T2>|array<T2>|T2|null) $function
 * @return array<int, T2>
 */
function flatMapArray(iterable $collection, Closure $function): array
{
    $result = [];
    foreach ($collection as $key => $value) {
        $mapped = $function($value, $key, $collection);

        if (isIterable($mapped)) {
            foreach ($mapped as $item) {
                $result[] = $item;
            }
        } elseif (!isNull($mapped)) {
            $result[] = $mapped;
        }
    }
    return $result;
}
