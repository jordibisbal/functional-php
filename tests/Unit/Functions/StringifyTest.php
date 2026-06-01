<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Stringable;

use function j45l\functional\stringify;
use function PHPUnit\Framework\assertSame;

#[CoversFunction('j45l\functional\stringify')]
final class StringifyTest extends TestCase
{
    public function testNullRendersAsAngledNull(): void
    {
        assertSame('<NULL>', stringify(null));
    }

    public function testTrueRendersAsAngledTrue(): void
    {
        assertSame('<TRUE>', stringify(true));
    }

    public function testFalseRendersAsAngledFalse(): void
    {
        assertSame('<FALSE>', stringify(false));
    }

    public function testArrayRendersAsAngledArrayIgnoringContents(): void
    {
        assertSame('<ARRAY>', stringify([1, 2, 3]));
        assertSame('<ARRAY>', stringify([]));
    }

    /**
     * @return array<string, array{int|float|string, string}>
     */
    public static function shortScalarProvider(): array
    {
        return [
            'integer' => [42, '42'],
            'negative integer' => [-7, '-7'],
            'float' => [3.14, '3.14'],
            'short string' => ['hello', 'hello'],
            'empty string' => ['', ''],
        ];
    }

    #[DataProvider('shortScalarProvider')]
    public function testShortScalarsRenderAsTheirStringForm(int|float|string $value, string $expected): void
    {
        assertSame($expected, stringify($value));
    }

    public function testLongStringIsTruncatedWithEllipsisAtThe100CharCap(): void
    {
        $value = str_repeat('a', 250);

        assertSame(str_repeat('a', 99) . '…', stringify($value));
    }

    public function testStringableRendersUsingItsStringConversion(): void
    {
        $stringable = new class implements Stringable {
            public function __toString(): string
            {
                return 'I am stringable';
            }
        };

        assertSame('I am stringable', stringify($stringable));
    }

    public function testObjectRendersAsItsClassName(): void
    {
        $object = new \stdClass();

        assertSame(\stdClass::class, stringify($object));
    }

    public function testResourceRendersAsItsResourceType(): void
    {
        $resource = fopen('php://memory', 'rb');
        self::assertNotFalse($resource);

        try {
            assertSame('stream', stringify($resource));
        } finally {
            fclose($resource);
        }
    }
}