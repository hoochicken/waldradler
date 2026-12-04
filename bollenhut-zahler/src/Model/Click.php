<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

/** One stored click: which area (= CSV "type"), when, and where (if allowed). */
final class Click
{
    public function __construct(
        public readonly string $area,
        public readonly DateTimeImmutable $timestamp,
        public readonly ?GeoPoint $geo = null,
    ) {
    }
}
