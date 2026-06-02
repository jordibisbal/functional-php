<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;

use function array_slice as arraySlice;
use function is_array as isArray;
use function is_null as isNull;
use function iterator_to_array as iteratorToArray;

/**
 * Lazy: yields all but the first element. With $predicate, filters first then drops one.
 *
 * @template T
 * @phpstan-param iterable<T> $collection
 * @phpstan-param Closure(T, string|int): bool $predicate
 * @phpstan-return Generator<int|string, T>
 */
function tail(iterable $collection, ?Closure $predicate = null): Generator
{
    if (!isNull($predicate)) {
        yield from tail(select($collection, $predicate));
        return;
    }

    $first = true;
    foreach ($collection as $key => $value) {
        if ($first) {
            $first = false;
            continue;
        }
        yield $key => $value;
    }
}

/**
 * Eager (`array`-returning) sibling of {@see tail()}.
 *
 * @template T
 * @phpstan-param iterable<T> $collection
 * @phpstan-param Closure(T, string|int): bool $predicate
 * @phpstan-return array<int|string, T>
 */
function tailArray(iterable $collection, ?Closure $predicate = null): array
{
    if (!isNull($predicate)) {
        return tailArray(selectArray($collection, $predicate));
    }

    return arraySlice(isArray($collection) ? $collection : iteratorToArray($collection), 1, preserve_keys: true);
}
