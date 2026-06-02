<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;

/**
 * Lazy: yields the elements for which $predicate returns falsy.
 *
 * @template T
 * @phpstan-param iterable<T> $collection Collection
 * @phpstan-param Closure(T, mixed, iterable<T>): bool $predicate
 * @phpstan-return Generator<int|string, T>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function reject(iterable $collection, ?Closure $predicate = null): Generator
{
    $predicate ??= static fn (mixed $x, $_1, $_2) => (bool) $x;

    foreach ($collection as $key => $value) {
        if (!$predicate($value, $key, $collection)) {
            yield $key => $value;
        }
    }
}

/**
 * Eager (`array`-returning) sibling of {@see reject()}.
 *
 * @template T
 * @phpstan-param iterable<T> $collection
 * @phpstan-param Closure(T, mixed, iterable<T>): bool $predicate
 * @phpstan-return array<int|string, T>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function rejectArray(iterable $collection, ?Closure $predicate = null): array
{
    $predicate ??= static fn (mixed $x, $_1, $_2) => (bool) $x;

    $result = [];
    foreach ($collection as $key => $value) {
        if (!$predicate($value, $key, $collection)) {
            $result[$key] = $value;
        }
    }
    return $result;
}
