<?php

declare(strict_types=1);

namespace j45l\functional;

use Generator;

/**
 * Lazy: extracts a property from each element.
 *
 * @param iterable<mixed> $collection
 * @param string|array<string> $propertyName
 * @param mixed|null $defaultValue
 * @return Generator<int|string, mixed>
 * @no-named-arguments
 * @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection
 */
function pluck(iterable $collection, string|array $propertyName, mixed $defaultValue = null): Generator
{
    return map($collection, fn ($item) => pick($item, $propertyName, $defaultValue));
}

/**
 * Eager (`array`-returning) sibling of {@see pluck()}.
 *
 * @param iterable<mixed> $collection
 * @param string|array<string> $propertyName
 * @param mixed|null $defaultValue
 * @return array<int|string, mixed>
 * @no-named-arguments
 * @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection
 */
function pluckArray(iterable $collection, string|array $propertyName, mixed $defaultValue = null): array
{
    return mapArray($collection, fn ($item) => pick($item, $propertyName, $defaultValue));
}
