<?php

declare(strict_types=1);

namespace App\Model;

/** Display model for one counter tile. */
final class Area
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $image,
        /** @var list<string> URL paths, one is played at random per click */
        public readonly array $sounds,
        public readonly int $total,
    ) {
    }
}
