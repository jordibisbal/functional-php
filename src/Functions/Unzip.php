<?php

declare(strict_types=1);

namespace j45l\functional;

/**
 * @param    iterable<mixed> $collection
 * @return   array{mixed, mixed}
 */
function unzip(iterable $collection, mixed $defaultLeft = null, mixed $defaultRight = null): array
{
    $defaultRight ??= $defaultLeft;

    return reduce(
        $collection,
        fn ($initial, $item) =>
        [
            [...$initial[0], $item[0] ?? $defaultLeft],
            [...$initial[1], $item[1] ?? $defaultRight]
        ],
        [[], []]
    );
}
