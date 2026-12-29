<?php
declare(strict_types=1);

/**
 * Escape a value before displaying it in HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build an application URL.
 */
function url(string $path = ''): string
{
    return rtrim(URLROOT, '/') . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

/**
 * Build a public asset URL.
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * Redirect to an application URL.
 */
function redirect(string $path = ''): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Render a view inside a layout.
 */
function view(string $name, array $data = [], ?string $layout = 'main'): void
{
    App\Libs\View::render($name, $data, $layout);
}
