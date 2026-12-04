<?php

declare(strict_types=1);

namespace App\Repo;

use App\Model\Click;
use RuntimeException;

/**
 * Stores clicks in one JSON file, separated per area:
 *
 * {
 *   "updated": "2026-12-04T20:15:00+01:00",
 *   "areas": {
 *     "bollenhut": { "total": 2, "clicks": [ {"area": "bollenhut", "timestamp": "...", "geo": {...}|null}, ... ] },
 *     ...
 *   }
 * }
 *
 * Every access holds a file lock, so parallel clicks cannot overwrite each other.
 * A broken JSON file is never overwritten: the read throws instead.
 */
final class ClickRepo
{
    /** @param list<string> $areaKeys */
    public function __construct(
        private readonly string $file,
        private readonly array $areaKeys,
    ) {
    }

    /** @return array<string, int> area key => total */
    public function totals(): array
    {
        return $this->extractTotals($this->read());
    }

    /** @return list<Click> all clicks of all areas, oldest first */
    public function all(): array
    {
        $clicks = [];
        foreach ($this->read()['areas'] as $area) {
            foreach ($area['clicks'] as $click) {
                $clicks[] = Click::fromArray($click);
            }
        }
        usort($clicks, static fn (Click $a, Click $b): int => $a->timestamp <=> $b->timestamp);

        return $clicks;
    }

    /** Stores the click, updates the area total and returns the new totals. */
    public function add(Click $click): array
    {
        $data = $this->update(static function (array $data) use ($click): array {
            $data['areas'][$click->area]['clicks'][] = $click->toArray();
            $data['areas'][$click->area]['total'] = count($data['areas'][$click->area]['clicks']);
            $data['updated'] = $click->timestamp->format(DATE_ATOM);

            return $data;
        });

        return $this->extractTotals($data);
    }

    private function read(): array
    {
        if (!is_file($this->file)) {
            return $this->decode('');
        }

        $handle = $this->open('rb');
        try {
            flock($handle, LOCK_SH);
            return $this->decode((string) stream_get_contents($handle));
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /** @param callable(array): array $change */
    private function update(callable $change): array
    {
        $dir = dirname($this->file);
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException("Cannot create {$dir}");
        }

        $handle = $this->open('c+b');
        try {
            flock($handle, LOCK_EX);
            $data = $change($this->decode((string) stream_get_contents($handle)));

            $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, $json . "\n");
            fflush($handle);

            return $data;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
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

    /** Decodes the file and makes sure every configured area exists. */
    private function decode(string $raw): array
    {
        $data = trim($raw) === '' ? [] : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            throw new RuntimeException("Unexpected content in {$this->file}");
        }

        $data['updated'] ??= null;
        $data['areas'] ??= [];
        foreach ($this->areaKeys as $key) {
            $data['areas'][$key]['total'] ??= 0;
            $data['areas'][$key]['clicks'] ??= [];
        }

        return $data;
    }

    /** @return array<string, int> */
    private function extractTotals(array $data): array
    {
        $totals = [];
        foreach ($this->areaKeys as $key) {
            $totals[$key] = (int) $data['areas'][$key]['total'];
        }

        return $totals;
    }
}
