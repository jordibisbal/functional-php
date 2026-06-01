<?php

declare(strict_types=1);

namespace j45l\functional\Guards;

use RuntimeException;

final readonly class GuardingString
{
    private function __construct(private string $value)
    {
    }

    public static function for(string $value): self
    {
        return new self($value);
    }

    public function isIdentifier(): string
    {
        return match (true) {
            (preg_match('/^\w+$/', $this->value) === 1) => $this->value,
            default => throw new RuntimeException('The given string is not a valid identifier.')
        };
    }
}
