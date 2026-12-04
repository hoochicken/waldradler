<?php

declare(strict_types=1);

return [
    'title'     => 'WaldRadler-Zähler',
    'timezone'  => 'Europe/Berlin',
    'data_file' => __DIR__ . '/data/clicks.json',
    'views_dir' => __DIR__ . '/views',
    'public_dir' => __DIR__,

    // key => display data; the key is what gets stored with each click.
    // image: file, sounds: folder (one is picked at random per click);
    // both relative to the project root (= web root).
    'areas' => [
        'bollenhut' => [
            'label' => 'Bollenhut',
            'image' => 'assets/images/bollenhut.png',
            'sounds' => 'assets/audio/bollenhut',
        ],
        'kuckucksuhr' => [
            'label' => 'Kuckucksuhr',
            'image' => 'assets/images/coo-coo-clock.png',
            'sounds' => 'assets/audio/coo-coo-clock',
        ],
        'windrad' => [
            'label' => 'Windrad',
            'image' => 'assets/images/wind-mill.png',
            'sounds' => 'assets/audio/wind-mill',
        ],
    ],
];
