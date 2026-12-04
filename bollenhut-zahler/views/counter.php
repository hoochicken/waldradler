<?php
/** @var string $title */
/** @var list<App\Model\Area> $areas */
?>
<header class="header">
    <h1><?= e($title) ?></h1>
</header>

<main class="counters">
    <?php foreach ($areas as $area): ?>
        <button type="button" class="counter"
                data-area="<?= e($area->key) ?>"
                data-sounds="<?= e(json_encode($area->sounds, JSON_UNESCAPED_SLASHES)) ?>">
            <img class="counter__image" src="<?= e($area->image) ?>" alt="">
            <span class="counter__label"><?= e($area->label) ?></span>
            <span class="counter__total" data-total><?= e($area->total) ?></span>
        </button>
    <?php endforeach; ?>
</main>

<p class="status" role="status" aria-live="polite" data-status></p>
