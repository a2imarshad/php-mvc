<?php

namespace App\Core;

class RouterBak2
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

    public function put($uri, $action, $middleware = null)
    {
        return $this->addRoute('PUT', $uri, $action, $middleware);
    }

    public function patch($uri, $action, $middleware = null)
    {
        return $this->addRoute('PATCH', $uri, $action, $middleware);
    }

    public function delete($uri, $action, $middleware = null)
    {
        return $this->addRoute('DELETE', $uri, $action, $middleware);
    }

    protected function addRoute($method, $uri, $action, $middleware)
    {
        // convert {id} or {id?} into regex
        $pattern = preg_replace('#\{([^}]+)\}#', '([^/]+)', $uri);
        $pattern = preg_replace('#\{([^}]+)\?\}#', '([^/]*)', $pattern);
        $pattern = "#^".$pattern."$#";

        $route = [
            'uri' => $uri,
            'pattern' => $pattern,
            'action' => $action,
            'middleware' => $middleware,
            'method' => $method,
            'name' => null,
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

        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches);

                $this->currentRoute = $route;

                if ($route['middleware']) {
                    $middlewareClass = "App\\Middleware\\{$route['middleware']}Middleware";
                    (new $middlewareClass)->handle();
                }

                [$controller, $actionMethod] = $route['action'];
                return (new $controller)->$actionMethod(...$matches);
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

    public function resource(string $name, string $controller, string $middleware = null)
    {
        $this->get("/$name", [$controller, 'index'], $middleware)->name("$name.index");
        $this->get("/$name/create", [$controller, 'create'], $middleware)->name("$name.create");
        $this->post("/$name", [$controller, 'store'], $middleware)->name("$name.store");
        $this->get("/$name/{id}", [$controller, 'show'], $middleware)->name("$name.show");
        $this->get("/$name/{id}/edit", [$controller, 'edit'], $middleware)->name("$name.edit");
        $this->put("/$name/{id}", [$controller, 'update'], $middleware)->name("$name.update");
        $this->patch("/$name/{id}", [$controller, 'update'], $middleware)->name("$name.update");
        $this->delete("/$name/{id}", [$controller, 'destroy'], $middleware)->name("$name.destroy");
    }

}
