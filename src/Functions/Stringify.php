<?php

declare(strict_types=1);

namespace j45l\functional;

use Stringable;

function stringify(mixed $value): string
{
    return match (true) {
        is_null($value) => '<NULL>',
        is_bool($value) => $value ? '<TRUE>' : '<FALSE>',
        is_array($value) => '<ARRAY>',
        is_scalar($value) => stringCappedAt((string) $value, 100),
        $value instanceof Stringable => stringCappedAt((string) $value, 100),
        is_object($value) => get_class($value),
        is_resource($value) => get_resource_type($value),
        default => gettype($value),
    };
}
