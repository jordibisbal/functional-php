<?php

declare(strict_types=1);

namespace j45l\functional;


function stringCappedAt(string $value, int $cap): string
{
    return strlen($value) <= $cap
        ? $value
        : substr($value, 0, $cap - 1) . '…';
}
