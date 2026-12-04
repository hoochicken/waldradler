<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\HttpException;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Model\Area;
use App\Model\Click;
use App\Model\GeoPoint;
use App\Repo\ClickRepo;
use App\Repo\SoundRepo;
use DateTimeImmutable;
use InvalidArgumentException;

final class CounterController
{
    /** @param array<string, array{label: string, image: string, sounds: string}> $areas */
    public function __construct(
        private readonly ClickRepo $repo,
        private readonly SoundRepo $sounds,
        private readonly View $view,
        private readonly array $areas,
        private readonly string $title,
    ) {
    }

    /** GET index.php – the page, rendered with the current totals. */
    public function index(Request $request): Response
    {
        $totals = $this->repo->totals();

        $areas = [];
        foreach ($this->areas as $key => $area) {
            $areas[] = new Area(
                $key,
                $area['label'],
                $area['image'],
                $this->sounds->files($area['sounds']),
                $totals[$key],
            );
        }

        return Response::html($this->view->render('counter', [
            'title' => $this->title,
            'areas' => $areas,
        ]));
    }

    /** GET ?r=totals – {"totals": {"bollenhut": 3, ...}} */
    public function totals(Request $request): Response
    {
        return Response::json(['totals' => $this->repo->totals()]);
    }

    /** POST ?r=click – body {"area": "bollenhut", "geo": {"lat":…, "lng":…, "accuracy":…} | null} */
    public function click(Request $request): Response
    {
        $input = $request->json();

        $area = $input['area'] ?? null;
        if (!is_string($area) || !isset($this->areas[$area])) {
            throw new HttpException(422, 'Unbekannter Bereich');
        }

        try {
            $geo = GeoPoint::fromArray($input['geo'] ?? null);
        } catch (InvalidArgumentException $e) {
            throw new HttpException(422, $e->getMessage());
        }

        $totals = $this->repo->add(new Click($area, new DateTimeImmutable(), $geo));

        return Response::json(['area' => $area, 'totals' => $totals], 201);
    }

    /** GET ?r=clicks – every click that has coordinates, as GeoJSON for a map. */
    public function clicks(Request $request): Response
    {
        $features = [];
        foreach ($this->repo->all() as $click) {
            if ($click->geo === null) {
                continue;
            }
            $features[] = [
                'type'       => 'Feature',
                'geometry'   => ['type' => 'Point', 'coordinates' => [$click->geo->lng, $click->geo->lat]],
                'properties' => [
                    'area'      => $click->area,
                    'label'     => $this->areas[$click->area]['label'] ?? $click->area,
                    'timestamp' => $click->timestamp->format(DATE_ATOM),
                    'accuracy'  => $click->geo->accuracy,
                ],
            ];
        }

        return Response::json(['type' => 'FeatureCollection', 'features' => $features], 200, 'application/geo+json');
    }
}
