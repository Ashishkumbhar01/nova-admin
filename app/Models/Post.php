<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Sanitizer;

class Post
{
    public static function all(int $limit = 50, int $offset = 0): array
    {
        return Database::fetchAll(
            "SELECT p.*, u.name as author_name FROM posts p LEFT JOIN users u ON p.author_id = u.id ORDER BY p.created_at DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::fetchOne(
            "SELECT p.*, u.name as author_name FROM posts p LEFT JOIN users u ON p.author_id = u.id WHERE p.id = ?",
            [$id]
        );
    }

    public static function create(array $data): int
    {
        $content = Sanitizer::sanitizeHtml($data['content'] ?? '');
        return Database::insert(
            "INSERT INTO posts (title, slug, content, excerpt, status, published_at, author_id) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['title'],
                $data['slug'],
                $content,
                $data['excerpt'] ?? '',
                $data['status'] ?? 'draft',
                $data['published_at'] ?? null,
                $data['author_id'] ?? null
            ]
        );
    }

    public static function update(int $id, array $data): bool
    {
        $content = Sanitizer::sanitizeHtml($data['content'] ?? '');
        Database::query(
            "UPDATE posts SET title = ?, slug = ?, content = ?, excerpt = ?, status = ?, published_at = ? WHERE id = ?",
            [
                $data['title'],
                $data['slug'],
                $content,
                $data['excerpt'] ?? '',
                $data['status'] ?? 'draft',
                $data['published_at'] ?? null,
                $id
            ]
        );
        return true;
    }

    public static function delete(int $id): bool
    {
        Database::query("DELETE FROM posts WHERE id = ?", [$id]);
        return true;
    }

    public static function count(): int
    {
        $res = Database::fetchOne("SELECT COUNT(*) as cnt FROM posts");
        return (int)($res['cnt'] ?? 0);
    }
}
