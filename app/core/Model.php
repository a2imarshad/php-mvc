<?php

namespace Core;

use PDO;

abstract class Model
{
    protected static string $table;
    protected static string $connection = 'main';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [];

    public static function connection(string $connection): static
    {
        $instance = new static();
        $instance::$connection = $connection;
        return $instance;
    }

    protected static function db(): PDO
    {
        return Database::connection(static::$connection);
    }

    public static function find(int $id): ?array
    {
        $stmt = static::db()->prepare("SELECT * FROM ".static::$table." WHERE ".static::$primaryKey." = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function all(): array
    {
        $stmt = static::db()->query("SELECT * FROM ".static::$table);
        return $stmt->fetchAll();
    }

    public static function where(string $column, mixed $value): array
    {
        $stmt = static::db()->prepare("SELECT * FROM ".static::$table." WHERE {$column} = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $data = static::filterFillable($data);
        $columns = implode(', ', array_keys($data));
        $placeholders = ':'.implode(', :', array_keys($data));

        $stmt = static::db()->prepare("INSERT INTO ".static::$table." ({$columns}) VALUES ({$placeholders})");
        $stmt->execute($data);

        return static::db()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $data = static::filterFillable($data);
        $setClause = implode(' = ?, ', array_keys($data)).' = ?';

        $stmt = static::db()->prepare("UPDATE ".static::$table." SET {$setClause} WHERE ".static::$primaryKey." = ?");
        return $stmt->execute([...array_values($data), $id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = static::db()->prepare("DELETE FROM ".static::$table." WHERE ".static::$primaryKey." = ?");
        return $stmt->execute([$id]);
    }

    protected static function filterFillable(array $data): array
    {
        if (empty(static::$fillable)) {
            return $data;
        }

        return array_intersect_key($data, array_flip(static::$fillable));
    }
}