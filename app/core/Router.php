<?php

namespace Core;

use Exception;

class Router
{
    private array $routes = [];
    private array $middlewareAliases = [
        'auth' => 'App\Middleware\AuthMiddleware',
        'guest' => 'App\Middleware\GuestMiddleware'
    ];

    public function get(string $uri, array $controller, array $middleware = []): void
    {
        $this->addRoute('GET', $uri, $controller, $middleware);
    }

    public function post(string $uri, array $controller, array $middleware = []): void
    {
        $this->addRoute('POST', $uri, $controller, $middleware);
    }

    private function addRoute(string $method, string $uri, array $controller, array $middleware): void
    {
        // Resolve middleware aliases
        $resolvedMiddleware = array_map(function ($mw) {
            return $this->middlewareAliases[$mw] ?? $mw;
        }, $middleware);

        $this->routes[] = [
            'method' => $method,
            'uri' => $uri,
            'controller' => $controller,
            'middleware' => $resolvedMiddleware
        ];
    }

    public function resolve(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $uri)) {
                // Handle middleware
                foreach ($route['middleware'] as $middlewareClass) {
                    $middleware = new $middlewareClass();
                    if (! $middleware->handle()) {
                        return;
                    }
                }

                // Handle controller
                [$controllerClass, $method] = $route['controller'];
                $controller = new $controllerClass();

                if (method_exists($controller, $method)) {
                    $params = $this->extractParams($route['uri'], $uri);
                    call_user_func_array([$controller, $method], $params);
                    return;
                }
            }
        }

        $this->handleNotFound();
    }

    private function matchRoute(array $route, string $method, string $uri): bool
    {
        if ($route['method'] !== $method) {
            return false;
        }

        $routePattern = $this->convertToRegex($route['uri']);
        return preg_match($routePattern, $uri);
    }

    private function convertToRegex(string $uri): string
    {
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $uri);
        return '#^'.$pattern.'$#';
    }

    private function extractParams(string $routeUri, string $requestUri): array
    {
        $routePattern = $this->convertToRegex($routeUri);
        preg_match($routePattern, $requestUri, $matches);
        return array_slice($matches, 1);
    }

    private function handleNotFound(): void
    {
        http_response_code(404);
        if (file_exists('views/errors/404.php')) {
            require 'views/errors/404.php';
        } else {
            echo "404 - Page Not Found";
        }
    }
}