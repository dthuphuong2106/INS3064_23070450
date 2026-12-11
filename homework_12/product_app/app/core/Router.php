<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    public function __construct(private array $routes)
    {
    }

    public function dispatch(string $method, string $route): void
    {
        $actions = $this->routes[$route] ?? [];

        if ($actions === []) {
            abortPage(404, 'Page not found.');
            return;
        }

        if (!isset($actions[$method])) {
            header('Allow: ' . implode(', ', array_keys($actions)));
            abortPage(405, 'Method not allowed.');
            return;
        }

        $actions[$method]();
    }
}
