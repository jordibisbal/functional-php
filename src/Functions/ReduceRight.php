<?php

declare(strict_types=1);

namespace j45l\functional;

use Traversable;

use function iterator_to_array as iteratorToArray;

/**
 * @phpstan-param iterable<mixed> $collection Collection
 * @phpstan-param callable(mixed $initial, mixed $value, mixed $index, mixed $collection): mixed $fn
 * @return        mixed|null
 * @noinspection  PhpPluralMixedCanBeReplacedWithArrayInspection
 */
function reduceRight(iterable $collection, callable $fn, mixed $initial = null): mixed
{
    $materialised = $collection instanceof Traversable ? iteratorToArray($collection) : $collection;

    foreach (array_reverse($materialised, true) as $index => $value) {
        $initial = $fn($initial, $value, $index, $materialised);
    }

    return $initial;
}
