<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;

use function is_iterable as isIterable;

/**
 * Walk a nested iterable, applying a (predicate, mapper) pair per depth level,
 * collecting the leaf values that match all the way down.
 *
 * Each $steps entry is `[predicate, mapper]`: predicate filters which nodes to
 * descend into / collect, mapper transforms the node before either descending
 * or yielding it. The function returns a flat array of values produced by the
 * deepest mapper that reached a leaf.
 *
 * @phpstan-param iterable<mixed> $collection
 * @phpstan-param array<array{
 *         0?:(Closure(mixed $value, mixed $key, iterable<mixed> $collection):bool),
 *         1?:(Closure(mixed $value, array<string|int> $path,iterable<mixed> $collection):mixed)
 *     }> $steps
 * @phpstan-return array<mixed>
 * @SuppressWarnings(PHPMD.UnusedFormalParameter)
 */
function collect(iterable $collection, array $steps): array
{
    return ($descend =
        static function (iterable $branch, array $steps, array $path) use (&$descend, $collection) {
            return let(
                first($steps)[0] ?? trueFn(...),
                first($steps)[1] ?? identity(...),
                iterator_to_array(tail($steps))
            )(static fn ($currentPredicate, $currentMapper, $rest) => reduce(
                $branch,
                fn ($projections, $node, $index) => [
                    ...$projections,
                    ...$currentPredicate($node, $index, $branch)
                        ? match (true) {
                            empty($rest) => [$index => $currentMapper($node, $path, $collection)],
                            isIterable($mappedNode = $currentMapper($node, $path, $collection)) =>
                                $descend($mappedNode, $rest, [...$path, $index]),
                            default => []
                        }
                        : []
                ],
                []
            ));
        }
    )($collection, $steps, []);
}
