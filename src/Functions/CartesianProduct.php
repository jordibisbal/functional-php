<?php

namespace j45l\functional;

use j45l\functional\Tuples\Pair;
use Closure;

use function array_values as arrayValues;
use function is_array as isArray;
use function iterator_to_array as iteratorToArray;

/**
 * @param iterable<iterable<mixed>> $collections
 * @param null|Closure(mixed, mixed): mixed $productFunction
 * @return array<mixed>
 * @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection
  */
function cartesianProduct(iterable $collections, Closure $productFunction = null): array
{
    $collections = isArray($collections) ? $collections : iteratorToArray($collections);

    $productFunction = $productFunction ?? static fn ($one, $another): Pair => Pair::from($one, $another);
    $product = static fn ($first, $second) => reduce(
        $first,
        fn ($acc, $element) =>
            [...$acc, ...map($second, fn ($secondElement) => $productFunction($element, $secondElement))],
        []
    );
    $normalize = static fn (iterable $collection) => arrayValues(toArray($collection));

    return match (true) {
        count($collections) === 0 => [],
        count($collections) === 1 => toArray(head($collections)),
        count($collections) === 2 => with(...$collections)(
            static fn ($first, $second) => $product($normalize($first), $normalize($second))
        ),
        default => cartesianProduct(
            /** @phpstan-ignore-next-line */
            [head($collections), cartesianProduct(iteratorToArray(tail($collections)), $productFunction)],
            $productFunction
        )
    };
}
