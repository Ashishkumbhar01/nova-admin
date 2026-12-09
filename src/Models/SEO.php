<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class SEO
{
    public static function getFor(string $contentType, int $contentId): ?array
    {
        return Database::fetchOne(
            "SELECT * FROM seo_meta WHERE content_type = ? AND content_id = ?",
            [$contentType, $contentId]
        );
    }

    public static function save(string $contentType, int $contentId, array $data): void
    {
        $existing = self::getFor($contentType, $contentId);
        if ($existing) {
            Database::query(
                "UPDATE seo_meta SET seo_title = ?, meta_description = ?, canonical_url = ?, robots = ?, og_title = ?, og_description = ?, og_image = ?, twitter_card = ? WHERE content_type = ? AND content_id = ?",
                [
                    $data['seo_title'] ?? '',
                    $data['meta_description'] ?? '',
                    $data['canonical_url'] ?? '',
                    $data['robots'] ?? 'index, follow',
                    $data['og_title'] ?? '',
                    $data['og_description'] ?? '',
                    $data['og_image'] ?? '',
                    $data['twitter_card'] ?? 'summary_large_image',
                    $contentType,
                    $contentId
                ]
            );
        } else {
            Database::insert(
                "INSERT INTO seo_meta (content_type, content_id, seo_title, meta_description, canonical_url, robots, og_title, og_description, og_image, twitter_card) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $contentType,
                    $contentId,
                    $data['seo_title'] ?? '',
                    $data['meta_description'] ?? '',
                    $data['canonical_url'] ?? '',
                    $data['robots'] ?? 'index, follow',
                    $data['og_title'] ?? '',
                    $data['og_description'] ?? '',
                    $data['og_image'] ?? '',
                    $data['twitter_card'] ?? 'summary_large_image'
                ]
            );
        }
    }
}
