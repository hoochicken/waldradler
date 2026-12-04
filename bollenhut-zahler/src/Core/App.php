<?php

declare(strict_types=1);

namespace App\Core;

use App\Controller\CounterController;
use App\Repo\ClickRepo;
use App\Repo\SoundRepo;
use Throwable;

/** Wires the dependencies together, registers the routes and turns errors into responses. */
final class App
{
    /** @param array{title:string, timezone:string, data_file:string, views_dir:string, public_dir:string, areas:array<string,array{label:string,image:string,sounds:string}>} $config */
    public function __construct(private readonly array $config)
    {
        date_default_timezone_set($config['timezone']);
    }

    public function handle(Request $request): Response
    {
        try {
            return $this->router()->dispatch($request);
        } catch (HttpException $e) {
            return Response::json(['error' => $e->getMessage()], $e->status);
        } catch (Throwable $e) {
            error_log((string) $e);
            return Response::json(['error' => 'Interner Fehler'], 500);
        }
    }

    private function router(): Router
    {
        $counter = new CounterController(
            new ClickRepo($this->config['data_file'], array_keys($this->config['areas'])),
            new SoundRepo($this->config['public_dir']),
            new View($this->config['views_dir']),
            $this->config['areas'],
            $this->config['title'],
        );

        $router = new Router();
        $router->get('home', $counter->index(...));
        $router->get('totals', $counter->totals(...));
        $router->get('clicks', $counter->clicks(...));
        $router->post('click', $counter->click(...));

        return $router;
    }
}
