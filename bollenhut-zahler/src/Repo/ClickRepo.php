<?php

declare(strict_types=1);

namespace App\Repo;

use App\Model\Click;
use App\Model\GeoPoint;
use DateTimeImmutable;
use RuntimeException;

/**
 * Stores clicks in a plain CSV file, one row per click, append-only:
 *
 *   timestamp,type,lat,lng,accuracy
 *   2026-12-04T20:15:00+01:00,bollenhut,48.05,8.2,12
 *   2026-12-04T20:16:10+01:00,windmill,,,
 *
 * Empty lat/lng/accuracy = no location. Totals are not stored: they are the row count per type.
 * Every access holds a file lock, so parallel clicks cannot interleave.
 */
final class ClickRepo
{
    private const HEADER = ['timestamp', 'type', 'lat', 'lng', 'accuracy'];

    /** @param list<string> $types */
    public function __construct(
        private readonly string $file,
        private readonly array $types,
    ) {
    }

    /** @return array<string, int> type => number of clicks */
    public function totals(): array
    {
        $totals = array_fill_keys($this->types, 0);
        foreach ($this->rows() as $row) {
            if (isset($totals[$row[1]])) {
                $totals[$row[1]]++;
            }
        }

        return $totals;
    }

    /** @return list<Click> all clicks, in the order they were stored */
    public function all(): array
    {
        return array_map(fn (array $row): Click => $this->toClick($row), $this->rows());
    }

    /** Appends the click and returns the new totals. */
    public function add(Click $click): array
    {
        $this->ensureDir();
        $handle = $this->open('ab');
        try {
            flock($handle, LOCK_EX);
            if (fstat($handle)['size'] === 0) {
                $this->writeRow($handle, self::HEADER);
            }
            $this->writeRow($handle, $this->toRow($click));
            fflush($handle);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }

        return $this->totals();
    }

    /** @return list<list<string>> data rows, header and blank lines skipped */
    private function rows(): array
    {
        if (!is_file($this->file)) {
            return [];
        }

        $handle = $this->open('rb');
        try {
            flock($handle, LOCK_SH);
            $rows = [];
            while (($row = fgetcsv($handle, null, ',', '"', '')) !== false) {
                if ($row === [null] || $row === self::HEADER) {
                    continue;
                }
                if (count($row) !== count(self::HEADER)) {
                    throw new RuntimeException("Broken row in {$this->file}: " . implode(',', $row));
                }
                $rows[] = $row;
            }

            return $rows;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /** @return list<string> */
    private function toRow(Click $click): array
    {
        return [
            $click->timestamp->format(DATE_ATOM),
            $click->area,
            (string) ($click->geo?->lat ?? ''),
            (string) ($click->geo?->lng ?? ''),
            (string) ($click->geo?->accuracy ?? ''),
        ];
    }

    /** @param list<string> $row */
    private function toClick(array $row): Click
    {
        [$timestamp, $type, $lat, $lng, $accuracy] = $row;
        $geo = $lat === '' || $lng === ''
            ? null
            : new GeoPoint((float) $lat, (float) $lng, $accuracy === '' ? null : (float) $accuracy);

        return new Click($type, new DateTimeImmutable($timestamp), $geo);
    }

    /** @param resource $handle */
    private function writeRow($handle, array $row): void
    {
        if (fputcsv($handle, $row, ',', '"', '') === false) {
            throw new RuntimeException("Cannot write {$this->file}");
        }
    }

    private function ensureDir(): void
    {
        $dir = dirname($this->file);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException("Cannot create {$dir}");
        }
    }

    /** @return resource */
    private function open(string $mode)
    {
        $handle = fopen($this->file, $mode);
        if ($handle === false) {
            throw new RuntimeException("Cannot open {$this->file}");
        }

        return $handle;
    }
}
