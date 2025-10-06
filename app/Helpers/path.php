<?php

function base_path($path = '')
{
    return rtrim(BASE_PATH.'/'.ltrim($path, '/'), '/');
}

function app_path($path = '')
{
    return base_path('app'.($path ? "/$path" : ''));
}

function config_path($path = '')
{
    return base_path('config'.($path ? "/$path" : ''));
}

function resource_path($path = '')
{
    return base_path('resources'.($path ? "/$path" : ''));
}

function view_path($path = '')
{
    $path = str_replace('.', '/', $path);
    return resource_path('views'.($path ? "/$path.php" : ''));
}

function storage_path($path = '')
{
    return base_path('storage'.($path ? "/$path" : ''));
}

function public_path($path = '')
{
    return base_path('public'.($path ? "/$path" : ''));
}

function partial($view, $data = [])
{
    $file = view_path("partials/$view");
    if (! file_exists($file))
        throw new Exception("Partial [{$view}] not found.");
    extract($data);
    require $file;
}

// function route($name, $params = [])
// {
//     global $router;
//     $route = $router->getNamedRoute($name);

//     if (! $route) {
//         throw new Exception("Route [$name] not found."); // ✅ stop masking error
//     }

//     $uri = $route['uri'];

//     // Replace {param} with provided values
//     foreach ($params as $key => $value) {
//         $uri = preg_replace('/\{'.$key.'\??\}/', $value, $uri);
//     }

//     // Remove any leftover optional params
//     $uri = preg_replace('/\{[^}]+\?\}/', '', $uri);

//     return $uri;
// }

// function route(string $name, array $params = []): string
// {
//     global $router;

//     $route = $router->getNamedRoute($name);

//     if (! $route) {
//         throw new Exception("Route [$name] not defined.");
//     }

//     $uri = $route['uri'];

//     // Replace {param} with values
//     foreach ($params as $key => $value) {
//         $uri = preg_replace('/\{'.$key.'\??\}/', $value, $uri);
//     }

//     // Remove any optional params left
//     $uri = preg_replace('/\{[^}]+\?\}/', '', $uri);

//     return rtrim(config('app.url'), '/').'/'.ltrim($uri, '/');
// }

// function route(string $name, array $params = []): string
// {
//     global $router;

//     $route = $router->getNamedRoute($name);

//     if (! $route) {
//         throw new Exception("Route [$name] not defined.");
//     }

//     $uri = $route['uri'];

//     // Replace {param} or {param?}
//     foreach ($params as $key => $value) {
//         $safeValue = urlencode($value); // avoid slash issues
//         $uri = preg_replace('/\{'.$key.'\??\}/', $safeValue, $uri);
//     }

//     // Remove any leftover optional params like {id?}
//     $uri = preg_replace('/\{[^}]+\?\}/', '', $uri);

//     // Kalau masih ada {param} → tak lengkap
//     if (preg_match('/\{[^}]+\}/', $uri)) {
//         throw new Exception("Missing parameters for route [$name]: $uri");
//     }

//     return rtrim(config('app.url'), '/').'/'.ltrim($uri, '/');
// }

function route(string $name, array $params = []): string
{
    global $router;

    $route = $router->getNamedRoute($name);

    if (! $route) {
        throw new Exception("Route [$name] not defined.");
    }

    $uri = $route['uri'];

    // Replace {param} or {param?}
    foreach ($params as $key => $value) {
        $safeValue = urlencode($value);
        $uri = preg_replace('/\{'.$key.'\??\}/', $safeValue, $uri);
    }

    // Remove leftover optional params
    $uri = preg_replace('/\{[^}]+\?\}/', '', $uri);

    // Kalau masih ada {param} yang tak diisi
    if (preg_match('/\{[^}]+\}/', $uri)) {
        throw new Exception("Missing parameters for route [$name]: $uri");
    }

    // return relative path
    return '/'.ltrim($uri, '/');
}

function routeUrl(string $name, array $params = []): string
{
    // pakai route() dulu → relative, lepas tu prepend dengan APP_URL
    $relative = route($name, $params);

    return rtrim(config('app.url'), '/').$relative;
}
