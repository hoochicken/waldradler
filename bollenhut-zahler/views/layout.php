<?php
/** @var string $title */
/** @var string $content */
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="app.js" defer></script>
</head>
<body>
<?= $content ?>
</body>
</html>
