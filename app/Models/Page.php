<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Sanitizer;

class Page
{
    public static function all(): array
    {
        return Database::fetchAll("SELECT p.*, u.name as author_name FROM pages p LEFT JOIN users u ON p.author_id = u.id ORDER BY p.created_at DESC");
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne("SELECT * FROM pages WHERE id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        $content = Sanitizer::sanitizeHtml($data['content'] ?? '');
        return Database::insert(
            "INSERT INTO pages (title, slug, content, status, author_id) VALUES (?, ?, ?, ?, ?)",
            [$data['title'], $data['slug'], $content, $data['status'] ?? 'draft', $data['author_id'] ?? null]
        );
    }

    public static function update(int $id, array $data): bool
    {
        $content = Sanitizer::sanitizeHtml($data['content'] ?? '');
        Database::query(
            "UPDATE pages SET title = ?, slug = ?, content = ?, status = ? WHERE id = ?",
            [$data['title'], $data['slug'], $content, $data['status'] ?? 'draft', $id]
        );
        return true;
    }

    public static function delete(int $id): bool
    {
        Database::query("DELETE FROM pages WHERE id = ?", [$id]);
        return true;
    }
}
