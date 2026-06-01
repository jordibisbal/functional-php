<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Guards;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RuntimeException;

use j45l\functional\Guards\GuardingString;

use function PHPUnit\Framework\assertSame;

#[CoversClass(GuardingString::class)]
final class GuardingStringTest extends TestCase
{
    public function testForReturnsAGuardingStringInstance(): void
    {
        assertSame('id_42', GuardingString::for('id_42')->isIdentifier());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function validIdentifierProvider(): array
    {
        return [
            'lowercase' => ['identifier'],
            'uppercase' => ['IDENTIFIER'],
            'mixed case' => ['SomeIdentifier'],
            'digits only' => ['1234'],
            'with underscore' => ['snake_case_id'],
            'leading underscore' => ['_private'],
            'leading digit' => ['1up'],
            'single char' => ['a'],
        ];
    }

    #[DataProvider('validIdentifierProvider')]
    public function testIsIdentifierReturnsTheStringWhenItMatchesTheIdentifierPattern(string $value): void
    {
        assertSame($value, GuardingString::for($value)->isIdentifier());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidIdentifierProvider(): array
    {
        return [
            'empty string' => [''],
            'contains space' => ['hello world'],
            'contains hyphen' => ['kebab-case'],
            'contains dot' => ['name.with.dots'],
            'contains slash' => ['path/like'],
            'starts with space' => [' leading'],
            'trailing space' => ['trailing '],
            'unicode punctuation' => ['name!'],
        ];
    }

    #[DataProvider('invalidIdentifierProvider')]
    public function testIsIdentifierThrowsWhenTheStringDoesNotMatchTheIdentifierPattern(string $value): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('The given string is not a valid identifier.');

        GuardingString::for($value)->isIdentifier();
    }
}