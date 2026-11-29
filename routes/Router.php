<?php
declare(strict_types=1);

final class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    public function get(string $route, callable $action): void
    {
        $this->add($route, 'GET', $action);
    }

    public function post(string $route, callable $action): void
    {
        $this->add($route, 'POST', $action);
    }

    public function dispatch(string $route): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $action = $this->routes[$route][$method] ?? null;

        if ($action === null) {
            if (isset($this->routes[$route])) {
                http_response_code(405);
                header('Allow: ' . implode(', ', array_keys($this->routes[$route])));
                exit('Método HTTP no permitido.');
            }

            http_response_code(404);
            render('errors/404', ['title' => 'Página no encontrada']);
            return;
        }

        $action();
    }

    private function add(string $route, string $method, callable $action): void
    {
        $this->routes[$route][$method] = $action;
    }
}
