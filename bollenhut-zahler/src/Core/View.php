<?php

declare(strict_types=1);

namespace App\Core;

/** Renders plain PHP templates from the views directory into a layout. */
final class View
{
    public function __construct(private readonly string $dir)
    {
    }

    /** @param array<string, mixed> $params */
    public function render(string $template, array $params = [], string $layout = 'layout'): string
    {
        $content = $this->renderFile($template, $params);

        return $this->renderFile($layout, ['content' => $content] + $params);
    }

    /** @param array<string, mixed> $params */
    private function renderFile(string $template, array $params): string
    {
        $file = $this->dir . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: {$template}");
        }

        ob_start();
        // static closure: the template only sees its params, not $this
        (static function (string $__file, array $__params): void {
            extract($__params, EXTR_SKIP);
            require $__file;
        })($file, $params);

        return (string) ob_get_clean();
    }
}
