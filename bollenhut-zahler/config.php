<?php

declare(strict_types=1);

return [
    'title'     => 'WaldRadler-Zähler',
    'timezone'  => 'Europe/Berlin',
    'data_file' => __DIR__ . '/data/clicks.json',
    'views_dir' => __DIR__ . '/views',

    // key => label; image and sound are "<key>.png" / "<key>.mp3" in the project root
    'areas' => [
        'bollenhut'   => 'Bollenhut',
        'kuckucksuhr' => 'Kuckucksuhr',
        'windrad'     => 'Windrad',
    ],
];
