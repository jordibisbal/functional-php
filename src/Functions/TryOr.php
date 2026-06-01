<?php

declare(strict_types=1);

namespace j45l\functional;

use Closure;
use Throwable;

/**
 * @template T2
 * @template T3
 *
 * @param Closure(): T2 $function
 * @param Closure(): T3 $default
 *
 * @return T2|T3
 */
function tryOr(Closure $function, Closure $default): mixed
{
    try {
        return $function();
    } catch (Throwable) {
        return $default();
    }
}
