<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

/** One stored click: which area, when, and where (if allowed). */
final class Click
{
    public function __construct(
        public readonly string $area,
        public readonly DateTimeImmutable $timestamp,
        public readonly ?GeoPoint $geo = null,
    ) {
    }

    /** @param array{area: string, timestamp: string, geo: ?array} $data */
    public static function fromArray(array $data): self
    {
        return new self($data['area'], new DateTimeImmutable($data['timestamp']), GeoPoint::fromArray($data['geo'] ?? null));
    }

    /** @return array{area: string, timestamp: string, geo: ?array} */
    public function toArray(): array
    {
        return [
            'area'      => $this->area,
            'timestamp' => $this->timestamp->format(DATE_ATOM),
            'geo'       => $this->geo?->toArray(),
        ];
    }
}
