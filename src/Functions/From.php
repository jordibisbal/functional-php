<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Generator;

/**
 * Lazy: yields elements starting from (and including) the first one that satisfies $predicate.
 *
 * @template T
 * @phpstan-param iterable<T> $collection Collection
 * @phpstan-param Closure(T, mixed, iterable<T>): bool $predicate
 * @phpstan-return Generator<int|string, T>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function from(iterable $collection, ?Closure $predicate = null): Generator
{
    $predicate ??= static fn (mixed $x, $_1, $_2) => (bool) $x;

    $capture = false;
    foreach ($collection as $key => $value) {
        $capture = $capture || $predicate($value, $key, $collection);
        if ($capture) {
            yield $key => $value;
        }
    }
}

/**
 * Eager (`array`-returning) sibling of {@see from()}.
 *
 * @template T
 * @phpstan-param iterable<T> $collection
 * @phpstan-param Closure(T, mixed, iterable<T>): bool $predicate
 * @phpstan-return array<int|string, T>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function fromArray(iterable $collection, ?Closure $predicate = null): array
{
    $predicate ??= static fn (mixed $x, $_1, $_2) => (bool) $x;

    $result = [];
    $capture = false;
    foreach ($collection as $key => $value) {
        $capture = $capture || $predicate($value, $key, $collection);
        if ($capture) {
            $result[$key] = $value;
        }
    }
    return $result;
}
