<?php

declare(strict_types=1);

namespace j45l\functional\Guards;

use RuntimeException;

final readonly class GuardingArray
{
    /** @param array<mixed> $array */
    private function __construct(private array $array)
    {
    }

    /**
     * @param array<mixed> $array
     */
    public static function for(array $array): self
    {
        return new self($array);
    }

    /**
     * @param array<mixed> $superset
     *
     * @return array<mixed>
     */
    public function isSubsetOf(array $superset): array
    {
        return match (true) {
            empty(array_diff(array_values($this->array), array_values($superset))) => $this->array,
            default => throw new RuntimeException('The given subset is not a subset of the superset.')
        };
    }

    /**
     * @return array<mixed>
     **/
    public function hasAtLeast(int $count): array
    {
        return match (true) {
            count($this->array) >= $count => $this->array,
            default => throw new RuntimeException(sprintf(
                'The given array has not enough elements, %s expected.',
                $count
            ))
        };
    }

    /** @return array<mixed> */
    public function isEmpty(): array
    {
        return match (true) {
            empty($this->array) => $this->array,
            default => throw new RuntimeException('The given array is not empty.')
        };
    }
}
