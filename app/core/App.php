<?php

namespace Core;

use Exception;

class App
{
    private static array $bindings = [];

    public static function bind(string $key, callable $resolver): void
    {
        self::$bindings[$key] = $resolver;
    }

    public static function resolve(string $key)
    {
        if (! array_key_exists($key, self::$bindings)) {
            throw new Exception("No binding found for {$key}");
        }

        $resolver = self::$bindings[$key];
        return $resolver();
    }
}