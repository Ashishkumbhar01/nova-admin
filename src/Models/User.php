<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function all(): array
    {
        return Database::fetchAll("SELECT id, name, email, role, created_at FROM users");
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("SELECT id, name, email, role, created_at FROM users WHERE id = ?", [$id]);
    }

    public static function create(string $name, string $email, string $password, string $role = 'editor'): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        return Database::insert(
            "INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)",
            [$name, $email, $hash, $role]
        );
    }
}
