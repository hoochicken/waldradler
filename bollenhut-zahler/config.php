<?php

declare(strict_types=1);

return [
    'title'     => 'WaldRadler-Zähler',
    'timezone'  => 'Europe/Berlin',
    'data_file' => __DIR__ . '/data/clicks.csv',
    'views_dir' => __DIR__ . '/views',
    'public_dir' => __DIR__,

    // key => display data; the key is stored as "type" in data/clicks.csv – never rename it.
    // image: file, sounds: folder (one is picked at random per click);
    // both relative to the project root (= web root).
    'areas' => [
        'bollenhut' => [
            'label' => 'Bollenhut',
            'image' => 'assets/images/bollenhut.png',
            'sounds' => 'assets/audio/bollenhut',
        ],
        'coocoo' => [
            'label' => 'Kuckucksuhr',
            'image' => 'assets/images/coo-coo-clock.png',
            'sounds' => 'assets/audio/coo-coo-clock',
        ],
        'windmill' => [
            'label' => 'Windrad',
            'image' => 'assets/images/wind-mill.png',
            'sounds' => 'assets/audio/wind-mill',
        ],
    ],
];
