<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Guards;

use ArrayObject;
use Countable;
use InvalidArgumentException;
use LogicException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use j45l\functional\Guards\Guarding;
use j45l\functional\Test\Unit\Fixtures\ValueObjectA;
use j45l\functional\Test\Unit\Fixtures\ValueObjectB;

use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertSame;

#[CoversClass(Guarding::class)]
final class GuardingTest extends TestCase
{
    public function testIsAReturnsTheObjectWhenItIsAnInstanceOfTheClass(): void
    {
        $object = new ValueObjectA('a');

        assertSame($object, Guarding::isA($object, ValueObjectA::class));
    }

    public function testIsAAcceptsAClassNameThatNamesASubclass(): void
    {
        $className = self::asMixed(ValueObjectA::class);

        assertSame(ValueObjectA::class, self::asMixed(Guarding::isA($className, ValueObjectA::class)));
    }

    public function testIsAThrowsWhenTheObjectIsNotAnInstanceOfTheClass(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(sprintf(
            'The given object %s is not of a class %s',
            ValueObjectA::class,
            ValueObjectB::class
        ));

        Guarding::isA(new ValueObjectA('a'), ValueObjectB::class);
    }

    public function testIsAThrowsWhenTheClassNameDoesNotNameASubclass(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(sprintf(
            'The given class %s is not of a class %s',
            ValueObjectA::class,
            ValueObjectB::class
        ));

        Guarding::isA(ValueObjectA::class, ValueObjectB::class);
    }

    public function testArrayReturnsAGuardingArrayThatChainsWithItsAssertions(): void
    {
        $array = [1, 2, 3];

        assertSame($array, Guarding::array($array)->hasAtLeast(2));
    }

    public function testIsAReturnsTheChildWhenItMatchesEvenIfAFactoryIsProvided(): void
    {
        $object = new ValueObjectA('a');

        assertSame(
            $object,
            Guarding::isA(
                $object,
                ValueObjectA::class,
                /** @phpstan-ignore argument.type */
                fn ($_child, $_parent) => new InvalidArgumentException('nope')
            )
        );
    }

    public function testIsAThrowsTheFactoryBuiltExceptionWhenNotAnInstance(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('not the right class');

        Guarding::isA(
            new ValueObjectA('a'),
            ValueObjectB::class,
            /** @phpstan-ignore argument.type */
            fn ($_child, $_parent) => new InvalidArgumentException('not the right class')
        );
    }

    public function testIsADoesNotInvokeTheFactoryWhenChildMatches(): void
    {
        $invoked = false;
        $object = new ValueObjectA('a');

        $result = Guarding::isA(
            $object,
            ValueObjectA::class,
            /** @phpstan-ignore argument.type */
            function ($_child, $_parent) use (&$invoked): LogicException {
                $invoked = true;
                return new LogicException('this should never be built by the guard');
            }
        );

        assertSame($object, $result);
        self::assertFalse($invoked);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function notNullValuesProvider(): array
    {
        return [
            'int' => [42],
            'zero' => [0],
            'empty string' => [''],
            'false' => [false],
            'empty array' => [[]],
            'object' => [new ValueObjectA('a')],
        ];
    }

    #[DataProvider('notNullValuesProvider')]
    public function testIsNotNullReturnsTheValueWhenNotNull(mixed $value): void
    {
        assertSame($value, Guarding::isNotNull($value));
    }

    public function testIsNotNullThrowsWhenValueIsNull(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Value cannot be null.');

        Guarding::isNotNull(null);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function truthyValuesProvider(): array
    {
        return [
            'positive int' => [42],
            'negative int' => [-1],
            'non-empty string' => ['hello'],
            'array containing zero' => [[0]],
            'object' => [new ValueObjectA('a')],
        ];
    }

    #[DataProvider('truthyValuesProvider')]
    public function testIsTruthyReturnsTheValueWhenTruthy(mixed $value): void
    {
        assertSame($value, Guarding::isTruthy($value));
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function falsyValuesProvider(): array
    {
        return [
            'null' => [null],
            'false' => [false],
            'zero int' => [0],
            'zero float' => [0.0],
            'empty string' => [''],
            'zero string' => ['0'],
            'empty array' => [[]],
        ];
    }

    #[DataProvider('falsyValuesProvider')]
    public function testIsTruthyThrowsWhenValueIsFalsy(mixed $value): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Value must be truthy.');

        Guarding::isTruthy($value);
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function notFalseValuesProvider(): array
    {
        return [
            'null' => [null],
            'zero' => [0],
            'empty string' => [''],
            'empty array' => [[]],
            'positive int' => [42],
            'object' => [new ValueObjectA('a')],
        ];
    }

    #[DataProvider('notFalseValuesProvider')]
    public function testIsNotFalseReturnsTheValueWhenNotFalse(mixed $value): void
    {
        assertSame($value, Guarding::isNotFalse($value));
    }

    public function testIsNotFalseThrowsWhenFalse(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Value must not be false.');

        Guarding::isNotFalse(false);
    }

    public function testOneAndOnlyOneReturnsTheArrayWhenItHasASingleItem(): void
    {
        /** @var array<mixed> $array */
        $array = self::asMixed(['only']);

        assertEquals(['only'], Guarding::oneAndOnlyOne($array));
    }

    public function testOneAndOnlyOneReturnsTheCountableWhenItHasASingleItem(): void
    {
        $countable = new ArrayObject(['only']);

        /** @var Countable $passthrough */
        $passthrough = Guarding::oneAndOnlyOne($countable);

        assertSame(1, count($passthrough));
    }

    public function testOneAndOnlyOneThrowsWhenEmpty(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Countable must have just one item.');

        Guarding::oneAndOnlyOne([]);
    }

    public function testOneAndOnlyOneThrowsWhenMoreThanOne(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Countable must have just one item.');

        Guarding::oneAndOnlyOne([1, 2]);
    }

    /**
     * Erase a value's static type so PHPStan cannot pre-evaluate equality assertions
     * (see IdentityTest.php for the same pattern via a data provider).
     */
    private static function asMixed(mixed $value): mixed
    {
        return $value;
    }
}
