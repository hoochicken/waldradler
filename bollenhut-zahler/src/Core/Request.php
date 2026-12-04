<?php

declare(strict_types=1);

namespace App\Core;

use JsonException;

final class Request
{
    /** @param array<string, mixed> $query */
    public function __construct(
        private readonly string $method,
        private readonly array $query,
        private readonly string $body,
    ) {
    }

    public static function fromGlobals(): self
    {
        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            $_GET,
            (string) file_get_contents('php://input'),
        );
    }

    public function method(): string
    {
        return $this->method;
    }

    /** Route name from ?r=..., defaults to "home". */
    public function route(): string
    {
        $route = $this->query['r'] ?? 'home';

        return is_string($route) && $route !== '' ? $route : 'home';
    }

    /** @return array<string, mixed> decoded JSON body */
    public function json(): array
    {
        try {
            $data = json_decode($this->body, true, 16, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw new HttpException(400, 'Ungültiges JSON');
        }

        if (!is_array($data)) {
            throw new HttpException(400, 'JSON-Objekt erwartet');
        }

        return $data;
    }
}
