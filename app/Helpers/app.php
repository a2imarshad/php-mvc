<?php

function app($key = null)
{
    global $app;
    return $key ? $app->get($key) : $app;
}

function config($key, $default = null)
{
    // split into file and nested keys
    $segments = explode('.', $key);
    $file = array_shift($segments);

    // get config array
    $config = app("config.$file");

    if (! $segments) {
        return $config ?? $default;
    }

    // traverse nested keys
    foreach ($segments as $segment) {
        if (is_array($config) && array_key_exists($segment, $config)) {
            $config = $config[$segment];
        } else {
            return $default;
        }
    }

    return $config;
}

function auth(): \App\Core\Auth
{
    return app('auth');
}

function mailer(): \App\Core\Mailer
{
    return app('mailer');
}

function uploader(): \App\Core\Uploader
{
    return app('uploader');
}

function db($connection = null)
{
    $capsule = app('db');
    return $connection ? $capsule->getConnection($connection) : $capsule->getConnection();
}

function session(): \App\Core\Session
{
    return app('session');
}

function request(): \App\Core\Request
{
    return app('request');
}

function validator(): \App\Core\Validator
{
    return app('validator');
}

function dump(...$vars)
{
    echo "<pre style='background:#222;color:#0f0;padding:10px;border-radius:5px;'>";
    foreach ($vars as $v) {
        print_r($v);
        echo "\n";
    }
    echo "</pre>";
}

function dd(...$vars)
{
    dump(...$vars);
    exit;
}

function abort($code = 403, $message = null)
{
    if (ob_get_level())
        ob_end_clean();

    if (! headers_sent())
        http_response_code($code);

    $viewFile = view_path("errors/$code");
    $layoutFile = view_path('layouts/guest');
    $msg = $message ?: '';
    $title = "Error $code";

    if (file_exists($viewFile) && file_exists($layoutFile)) {
        include $layoutFile;
        // } elseif (file_exists($viewFile)) {
        //     include $viewFile;
    } else {
        echo "$code - ".($msg ?: 'Something went wrong');
    }
    exit;
}

function redirect($to = null)
{
    if ($to) {
        header("Location: $to");
        exit;
    }

    return new class
    {
        protected ?string $target = null;
        protected bool $back = false;

        public function route(string $name, array $params = [])
        {
            $this->target = route($name, $params);
            return $this;
        }

        public function back()
        {
            $this->back = true;
            return $this;
        }

        public function withInput(array $data = null)
        {
            session()->setOld($data ?: ($_POST ?: $_GET));
            return $this;
        }

        public function withErrors(array $errors)
        {
            session()->setErrors($errors);
            return $this;
        }

        public function with(string $key, $value)
        {
            session()->flash($key, $value);
            return $this;
        }

        protected function resolveTarget(): string
        {
            if ($this->back) {
                return $_SERVER['HTTP_REFERER']
                    ?? ($_SERVER['REQUEST_URI'] ?? '/');
            }
            return $this->target ?? '/';
        }

        public function send()
        {
            $url = $this->resolveTarget();
            header("Location: ".$url);
            exit;
        }

        public function __destruct()
        {
            if (! headers_sent()) {
                $this->send();
            }
        }
    };
}

function back($data = null)
{
    $redir = redirect()->back();

    if ($data) {
        $redir->withInput($data);
    }

    return $redir;
}

function can(string $ability, $model = null): bool
{
    return auth()->can($ability, $model);
}

function cannot(string $ability, $model = null): bool
{
    return ! can($ability, $model);
}
