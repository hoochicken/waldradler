<?php

declare(strict_types=1);

namespace App\Repo;

/** Lists the audio files of a sound folder below the web root. */
final class SoundRepo
{
    private const EXTENSIONS = ['mp3', 'ogg', 'wav', 'm4a'];

    public function __construct(private readonly string $publicDir)
    {
    }

    /**
     * @param string $folder path relative to the web root, e.g. "assets/audio/bollenhut"
     * @return list<string> URL paths of the audio files, sorted; empty if the folder is missing
     */
    public function files(string $folder): array
    {
        $folder = trim($folder, '/');
        $dir = $this->publicDir . '/' . $folder;
        if (!is_dir($dir)) {
            return [];
        }

        $files = [];
        foreach (scandir($dir) ?: [] as $name) {
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($extension, self::EXTENSIONS, true) && is_file($dir . '/' . $name)) {
                $files[] = $this->url($folder . '/' . $name);
            }
        }
        sort($files);

        return $files;
    }

    /** Encodes each path segment, so names with spaces or umlauts work as URLs. */
    private function url(string $path): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $path)));
    }
}
