<?php

namespace App\Core;

class RouterBak1
{
    protected $routes = [];
    protected $namedRoutes = [];
    protected $currentRoute = null;
    protected $lastAddedRoute = null;


    public function get($uri, $action, $middleware = null)
    {
        return $this->addRoute('GET', $uri, $action, $middleware);
    }

    public function post($uri, $action, $middleware = null)
    {
        return $this->addRoute('POST', $uri, $action, $middleware);
    }

    protected function addRoute($method, $uri, $action, $middleware)
    {
        $pattern = preg_replace('#\{([^}]+)\}#', '([^/]+)', $uri);
        $pattern = preg_replace('#\{([^}]+)\?\}#', '([^/]*)', $pattern);
        $pattern = "#^".$pattern."$#";

        $route = [
            'uri' => $uri,
            'pattern' => $pattern,
            'action' => $action,
            'middleware' => $middleware,
            'method' => $method,
            'name' => null
        ];

        $this->routes[$method][] = $route;

        $this->lastAddedRoute = &$this->routes[$method][array_key_last($this->routes[$method])];

        return $this; // allow chaining ->name()
    }


    public function name($name)
    {
        if ($this->lastAddedRoute === null) {
            throw new \Exception("No route available to name [$name]");
        }

        $this->lastAddedRoute['name'] = $name;
        $this->namedRoutes[$name] = $this->lastAddedRoute;

        return $this;
    }

    public function dispatch($uri, $method)
    {
        $uri = strtok($uri, '?');
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches);

                $this->currentRoute = $route;

                if ($route['middleware']) {
                    $middlewareClass = "App\\Middleware\\{$route['middleware']}Middleware";
                    (new $middlewareClass)->handle();
                }

                [$controller, $method] = $route['action'];
                return (new $controller)->$method(...$matches);
            }
        }

        abort(404);
    }

    public function getNamedRoute($name)
    {
        return $this->namedRoutes[$name] ?? null;
    }

    public function currentRoute()
    {
        return $this->currentRoute;
    }

    public function currentRouteName()
    {
        return $this->currentRoute['name'] ?? null;
    }
}
