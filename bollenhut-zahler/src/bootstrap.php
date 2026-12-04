<?php

declare(strict_types=1);

// PHP warnings go to the log, never into the response (they would break the JSON).
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// PSR-4 style autoloader: App\Foo\Bar -> src/Foo/Bar.php
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

/** HTML-escape a value for output in views. */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
