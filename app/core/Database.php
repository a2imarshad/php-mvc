<?php

namespace Core;

use PDO;

class Database
{
    private static array $connections = [];
    private static array $config;

    public static function init(): void
    {
        self::$config = require_once '../config/database.php';
    }

    public static function connection(string $name = 'main'): PDO
    {
        if (! isset(self::$connections[$name])) {
            $config = self::$config[$name];

            $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";

            self::$connections[$name] = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        }

        return self::$connections[$name];
    }
}