<?php

declare(strict_types=1);

namespace App\Model;

use InvalidArgumentException;

final class GeoPoint
{
    public function __construct(
        public readonly float $lat,
        public readonly float $lng,
        public readonly ?float $accuracy = null, // metres, as reported by the browser
    ) {
        if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
            throw new InvalidArgumentException('Koordinate außerhalb des gültigen Bereichs');
        }
    }

    /** null = no location (user declined or browser has none). */
    public static function fromArray(mixed $data): ?self
    {
        if ($data === null) {
            return null;
        }
        if (!is_array($data) || !is_numeric($data['lat'] ?? null) || !is_numeric($data['lng'] ?? null)) {
            throw new InvalidArgumentException('Ungültige Geodaten');
        }

        $accuracy = $data['accuracy'] ?? null;

        return new self((float) $data['lat'], (float) $data['lng'], is_numeric($accuracy) ? (float) $accuracy : null);
    }

    /** @return array{lat: float, lng: float, accuracy: ?float} */
    public function toArray(): array
    {
        return ['lat' => $this->lat, 'lng' => $this->lng, 'accuracy' => $this->accuracy];
    }
}
