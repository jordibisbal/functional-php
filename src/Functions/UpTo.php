<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;

/**
 * Lazy: yields elements up to and including the first one that satisfies $predicate.
 *
 * @template T
 * @phpstan-param iterable<T> $collection Collection
 * @phpstan-param Closure(T, mixed, iterable<T>): bool $predicate
 * @phpstan-return Generator<int|string, T>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function upTo(iterable $collection, ?Closure $predicate = null): Generator
{
    $predicate ??= static fn (mixed $x, $_1, $_2) => (bool) $x;

    foreach ($collection as $key => $value) {
        yield $key => $value;
        if ($predicate($value, $key, $collection)) {
            return;
        }
    }
}

/**
 * Eager (`array`-returning) sibling of {@see upTo()}.
 *
 * @template T
 * @phpstan-param iterable<T> $collection
 * @phpstan-param Closure(T, mixed, iterable<T>): bool $predicate
 * @phpstan-return array<int|string, T>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function upToArray(iterable $collection, ?Closure $predicate = null): array
{
    $predicate ??= static fn (mixed $x, $_1, $_2) => (bool) $x;

    $result = [];
    foreach ($collection as $key => $value) {
        $result[$key] = $value;
        if ($predicate($value, $key, $collection)) {
            return $result;
        }
    }
    return $result;
}
