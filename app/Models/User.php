<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static array $fillable = ['name', 'email', 'password'];

    public static function findByEmail(string $email): ?array
    {
        $stmt = static::db()->prepare("SELECT * FROM ".static::$table." WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }
}