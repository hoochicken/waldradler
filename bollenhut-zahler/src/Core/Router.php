<?php

declare(strict_types=1);

namespace App\Core;

/** Maps "METHOD + route name" (?r=...) to a handler returning a Response. */
final class Router
{
    /** @var array<string, array<string, callable(Request): Response>> */
    private array $routes = [];

    public function get(string $route, callable $handler): void
    {
        $this->routes['GET'][$route] = $handler;
    }

    public function post(string $route, callable $handler): void
    {
        $this->routes['POST'][$route] = $handler;
    }

    public function dispatch(Request $request): Response
    {
        $route = $request->route();
        $handler = $this->routes[$request->method()][$route] ?? null;

        if ($handler !== null) {
            return $handler($request);
        }

        foreach ($this->routes as $handlers) {
            if (isset($handlers[$route])) {
                throw new HttpException(405, 'Methode nicht erlaubt');
            }
        }

        throw new HttpException(404, 'Seite nicht gefunden');
    }
}
