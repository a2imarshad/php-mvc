<?php

namespace Core;

class Config
{
    private static array $config = [];
    private static bool $loaded = false;

    public static function load(): void
    {
        if (self::$loaded)
            return;

        $basePath = self::getBasePath();

        // Load all config files
        $configFiles = ['app', 'database'];

        foreach ($configFiles as $file) {
            $configPath = $basePath."/config/{$file}.php";
            if (file_exists($configPath)) {
                self::$config[$file] = require $configPath;
            }
        }

        self::$loaded = true;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::load();

        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $k) {
            if (! isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }

    public static function getBasePath(): string
    {
        // Try to find the base path
        $possiblePaths = [
            dirname(__DIR__),                    // From core folder
            dirname($_SERVER['SCRIPT_FILENAME']) // From public
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path.'/config/app.php')) {
                return $path;
            }
        }

        // Fallback to current directory parent
        return dirname(getcwd());
    }

    public static function path(string $type = 'base'): string
    {
        return self::get("app.paths.{$type}", self::getBasePath());
    }
}