<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Media
{
    public static function all(): array
    {
        return Database::fetchAll("SELECT m.*, u.name as uploader_name FROM media m LEFT JOIN users u ON m.uploader_id = u.id ORDER BY m.created_at DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM media WHERE id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        return Database::insert(
            "INSERT INTO media (name, filename, mime_type, size, path, alt_text, uploader_id) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['name'],
                $data['filename'],
                $data['mime_type'],
                $data['size'],
                $data['path'],
                $data['alt_text'] ?? '',
                $data['uploader_id'] ?? null
            ]
        );
    }

    public static function delete(int $id): bool
    {
        $media = self::find($id);
        if ($media && file_exists(__DIR__ . '/../../public/' . $media['path'])) {
            @unlink(__DIR__ . '/../../public/' . $media['path']);
        }
        Database::query("DELETE FROM media WHERE id = ?", [$id]);
        return true;
    }
}
