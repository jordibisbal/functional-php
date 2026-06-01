<?php

declare(strict_types=1);

namespace j45l\functional;

use Generator;

/**
 * Lazy: yields each input's items in order, preserving original keys.
 *
 * Unlike {@see merge()}, keys are NOT re-indexed — integer-key collisions
 * propagate (later items shadow earlier ones if materialised with default
 * key-preserving semantics). Use {@see merge()} / {@see mergeArray()} when
 * you want array_merge-style int re-indexing.
 *
 * @param iterable<mixed> ...$collections
 * @return Generator<int|string, mixed>
 */
function chain(iterable ...$collections): Generator
{
    foreach ($collections as $collection) {
        foreach ($collection as $key => $value) {
            yield $key => $value;
        }
    }
}
