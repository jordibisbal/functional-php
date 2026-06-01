<?php

declare(strict_types=1);

namespace j45l\functional\Guards;

use Closure;
use Countable;
use RuntimeException;
use UnexpectedValueException;

final class Guarding
{
    /**
     * @param array<mixed> $array
     *
     * @return GuardingArray
     */
    public static function array(array $array): GuardingArray
    {
        return GuardingArray::for($array);
    }

    /**
     * @template MT
     * @template TChild of MT
     * @template ME of RuntimeException
     *
     * @param TChild $child
     * @param class-string<MT> $parent
     * @param (Closure(TChild, class-string<MT>): ME) | null $exceptionFn
     *
     * @return TChild
     * @phpstan-return TChild
     *
     * @throws ME When child is not an instance of parent
     */
    public static function isA($child, string $parent, ?Closure $exceptionFn = null)
    {
        $exceptionFn ??= fn ($child, $parent) => new UnexpectedValueException(
            sprintf(
                'The given %s %s is not of a %s %s',
                is_string($child) ? 'class' : 'object',
                is_string($child) ? $child : get_class($child),
                'class',
                $parent,
            ),
        );

        return match (true) {
            is_a($child, $parent, true) => $child,
            default => throw $exceptionFn($child, $parent)
        };
    }

    /**
     * @template MT
     *
     * @param MT $x
     *
     * @return (MT is null ? never : MT)
     *
     * @phpstan-return (MT is null ? never : MT)
     *
     * @phpstan-assert !null $x
     *
     * @noinspection ReturnTypeCanBeDeclaredInspection
     */
    public static function isNotNull($x)
    {
        if (is_null($x)) {
            throw new RuntimeException('Value cannot be null.');
        }

        return $x;
    }

    /**
     * @template MT
     *
     * @param MT $x
     *
     * @return MT
     *
     * @phpstan-return MT
     *
     * @phpstan-assert !false $x
     * @phpstan-assert !null $x
     *
     * @noinspection ReturnTypeCanBeDeclaredInspection
     */
    public static function isTruthy($x)
    {
        /** @noinspection PhpUnnecessaryBoolCastInspection */
        if (!((bool) $x)) {
            throw new RuntimeException('Value must be truthy.');
        }

        return $x;
    }

    /**
     * @template MT
     *
     * @param MT $x
     *
     * @return MT
     * @phpstan-return MT
     *
     * @phpstan-assert !false $x
     * @phpstan-assert !null $x
     *
     * @noinspection ReturnTypeCanBeDeclaredInspection
     */
    public static function isNotFalse($x)
    {
        if ($x === false) {
            throw new RuntimeException('Value must not be false.');
        }

        return $x;
    }

    /**
     * @template MT of Countable|array
     *
     * @param MT $x
     *
     * @return MT
     *
     * @phpstan-return MT
     *
     * @noinspection PhpMissingReturnTypeInspection
     */
    public static function oneAndOnlyOne(Countable|array $x)
    {
        if (count($x) !== 1) {
            throw new RuntimeException('Countable must have just one item.');
        }

        return $x;
    }
}
