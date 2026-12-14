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
        $api = str_starts_with($route, '/api/');
        $parameters = [];
        if (preg_match('~^/api/products/([0-9]+)$~D', $route, $match)) {
            $id = positiveInt($match[1]);
            if ($id === null) {
                JsonResponse::error(400, 'A valid product ID is required.');
                return;
            }

            $route = '/api/products/{id}';
            $parameters = [$id];
        }
        $actions = $route === '/api/products/{id}' && $parameters === [] ? [] : ($this->routes[$route] ?? []);

        if ($actions === []) {
            $this->reject($api, 404, 'Page not found.');
            return;
        }

        if (!isset($actions[$method])) {
            header('Allow: ' . implode(', ', array_keys($actions)));
            $this->reject($api, 405, 'Method not allowed.');
            return;
        }

        $actions[$method](...$parameters);
    }

    private function reject(bool $api, int $status, string $message): void
    {
        if ($api) {
            JsonResponse::error($status, $message);
            return;
        }

        abortPage($status, $message);
    }
}
