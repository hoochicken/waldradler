<?php

declare(strict_types=1);

namespace App\Model;

/** Display model for one counter tile. */
final class Area
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly int $total,
    ) {
    }

    public function image(): string
    {
        return $this->key . '.png';
    }

    public function sound(): string
    {
        return $this->key . '.mp3';
    }
}
