<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use function array_keys as arrayKeys;
use function array_merge as arrayMerge;
use function array_unique as arrayUnique;
use function is_array as isArray;
use function iterator_to_array as iteratorToArray;

/**
 * @param iterable<iterable<mixed>> $collections
 * @return array<mixed>
 */
function zip(iterable $collections, ?Closure $interlaceFn = null): array
{
    $interlaceFn ??= static fn (...$items) => $items;

    $materialised = iteratorToArray(map(
        $collections,
        static fn (iterable $item) => isArray($item) ? $item : iteratorToArray($item),
    ));

    return let(reduce(
        $materialised,
        fn ($acc, $collection) => arrayUnique([...$acc, ...arrayKeys($collection)]),
        []
    ))(static fn (array $indices) => reduce(
        $indices,
        fn ($acc, $index) => arrayMerge(
            $acc,
            [$index => $interlaceFn(
                ...reduce(
                    $materialised,
                    fn ($acc, $collection) => [...$acc, $collection[$index] ?? null],
                    []
                )
            )]
        ),
        []
    ));
}
