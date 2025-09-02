<?php

function config(string $key, mixed $default = null): mixed
{
    return \Core\Config::get($key, $default);
}

function asset(string $path): string
{
    $baseUrl = rtrim(config('app.url'), '/');
    return $baseUrl.'/'.ltrim($path, '/');
}

function url(string $path = ''): string
{
    $baseUrl = rtrim(config('app.url'), '/');
    return $baseUrl.'/'.ltrim($path, '/');
}

function basePath(string $path = ''): string
{
    return config('app.paths.base').'/'.ltrim($path, '/');
}

function publicPath(string $path = ''): string
{
    return config('app.paths.public').'/'.ltrim($path, '/');
}

function storagePath(string $path = ''): string
{
    return config('app.paths.storage').'/'.ltrim($path, '/');
}

function redirect(string $path): void
{
    header("Location: $path");
    exit;
}

function view(string $view, array $data = []): void
{
    // Extract data variables
    extract($data);

    // Convert view dot notation to path
    $viewPath = str_replace('.', '/', $view);
    $viewFile = config('app.paths.views')."/{$viewPath}.php";

    if (file_exists($viewFile)) {
        require $viewFile;
    } else {
        throw new Exception("View {$view} not found at {$viewFile}");
    }
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['old'][$key] ?? $default;
}

function error(string $key): ?string
{
    return $_SESSION['errors'][$key][0] ?? null;
}

function hasError(string $key): bool
{
    return isset($_SESSION['errors'][$key]);
}

function session(string $key, mixed $default = null): mixed
{
    return $_SESSION[$key] ?? $default;
}

function setSession(string $key, mixed $value): void
{
    $_SESSION[$key] = $value;
}

function flashMessage(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function flash(string $key): ?string
{
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}

function hasFlash(string $key): bool
{
    return isset($_SESSION['flash'][$key]);
}

function csrf(): string
{
    if (! isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function dd(mixed $data): void
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    die;
}