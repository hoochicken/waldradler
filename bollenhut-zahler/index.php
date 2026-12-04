<?php

declare(strict_types=1);

/**
 * Single entry point (front controller). Every request goes through here:
 *   index.php            -> page with the three counters
 *   index.php?r=click    -> POST, stores one click
 *   index.php?r=totals   -> GET, current totals as JSON
 *   index.php?r=clicks   -> GET, all clicks with coordinates as GeoJSON
 */

require __DIR__ . '/src/bootstrap.php';

$config = require __DIR__ . '/config.php';

(new App\Core\App($config))
    ->handle(App\Core\Request::fromGlobals())
    ->send();
