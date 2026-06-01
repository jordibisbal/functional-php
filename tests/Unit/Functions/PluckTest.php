<?php

declare(strict_types=1);

namespace j45l\functional\Test\Unit\Functions;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function j45l\functional\pluck;

#[CoversFunction('j45l\functional\pluck')]
class PluckTest extends TestCase
{
    /**
     * @return array<array<mixed>>
     * @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection
     */
    public static function pluckDataProvider(): array
    {
        return [
            'No elements' => [[], [], 'none'],
            'With missing properties' => [
                ['emailValue', 'default'],
                [['email' => 'emailValue'], []],
                'email',
            ],
            'Nested' => [
                [123 => 'emailValue', 456 => 'secondEmail'],
                [123 => ['user' => ['email' => 'emailValue']], 456 => ['user' => ['email' => 'secondEmail']]],
                ['user', 'email'],
            ],
        ];
    }

    /**
     * @param mixed[] $expected
     * @param mixed[] $collection
     * @param mixed   $properties
     * @noinspection PhpPluralMixedCanBeReplacedWithArrayInspection
     */
    #[DataProvider('pluckDataProvider')]
    public function testPluck(array $expected, array $collection, mixed $properties): void
    {
        self::assertEquals($expected, iterator_to_array(pluck($collection, $properties, 'default')));
    }
}
