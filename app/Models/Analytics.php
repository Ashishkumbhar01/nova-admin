<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Analytics
{
    public static function record(string $page, string $ip, string $country = 'US'): int
    {
        $visitorHash = hash('sha256', $ip . date('Y-m-d'));
        return Database::insert(
            "INSERT INTO analytics (page, visitor_hash, country) VALUES (?, ?, ?)",
            [$page, $visitorHash, $country]
        );
    }

    public static function getSummary(): array
    {
        $totalViews = Database::fetchOne("SELECT COUNT(*) as total FROM analytics")['total'] ?? 0;
        $uniqueVisitors = Database::fetchOne("SELECT COUNT(DISTINCT visitor_hash) as total FROM analytics")['total'] ?? 0;
        $topCountries = Database::fetchAll("SELECT country, COUNT(*) as views FROM analytics GROUP BY country ORDER BY views DESC LIMIT 5");
        $recentVisits = Database::fetchAll("SELECT page, country, viewed_at FROM analytics ORDER BY viewed_at DESC LIMIT 10");

        return [
            'total_views' => (int)$totalViews,
            'unique_visitors' => (int)$uniqueVisitors,
            'top_countries' => $topCountries,
            'recent_visits' => $recentVisits
        ];
    }
}
