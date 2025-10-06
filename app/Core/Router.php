<?php

namespace App\Core;

use Illuminate\Database\Eloquent\Model;

class Router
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
        // handle optional params {id?}
        $pattern = preg_replace('#\{([^}]+)\?\}#', '([^/]*)', $uri);
        // handle normal params {id}
        $pattern = preg_replace('#\{([^}]+)\}#', '([^/]+)', $pattern);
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

        // support method spoofing
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches);

                $this->currentRoute = $route;

                // handle middleware
                if ($route['middleware']) {
                    $middlewareClass = "App\\Middleware\\{$route['middleware']}Middleware";
                    (new $middlewareClass)->handle();
                }

                [$controller, $actionMethod] = $route['action'];

                $ref = new \ReflectionMethod($controller, $actionMethod);
                $params = [];

                // detect placeholders {id}, {id?}, {model:slug}
                preg_match_all('#\{([^}]+)\}#', $route['uri'], $placeholders);

                $i = 0;
                foreach ($ref->getParameters() as $param) {
                    $type = $param->getType();
                    $value = $matches[$i] ?? null;

                    // if typehinted with model
                    if ($type instanceof \ReflectionNamedType && ! $type->isBuiltin()) {
                        $class = $type->getName();

                        if (is_subclass_of($class, Model::class)) {
                            $placeholder = $placeholders[1][$i] ?? null;

                            // default use model primary key
                            $key = (new $class)->getKeyName();

                            // custom key {model:slug}
                            if ($placeholder && strpos($placeholder, ':') !== false) {
                                [, $key] = explode(':', $placeholder, 2);
                            }

                            // if optional param missing → null
                            if ($value === null || $value === '') {
                                $params[] = null;
                            } else {
                                $params[] = $class::where($key, $value)->firstOrFail();
                            }

                            $i++;
                            continue;
                        }
                    }

                    // fallback to raw value or null
                    $params[] = ($value === '') ? null : $value;
                    $i++;
                }

                return (new $controller)->$actionMethod(...$params);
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
