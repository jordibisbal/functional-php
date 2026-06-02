<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;

/**
 * @phpstan-param iterable<mixed> $collection
 * @phpstan-param Closure(mixed $first, mixed $second): bool $bestPredicate
 * @noinspection  PhpPluralMixedCanBeReplacedWithArrayInspection
 */
function minBy(iterable $collection, Closure $bestPredicate, mixed $default = null): mixed
{
    return foldRight(
        $collection,
        function ($value, $acc) use ($bestPredicate) {
            return !$bestPredicate($value, $acc) ? $value : $acc;
        },
        $default
    );
}
