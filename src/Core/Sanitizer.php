<?php
declare(strict_types=1);

namespace App\Core;

class Sanitizer
{
    public static function sanitizeHtml(string $html): string
    {
        $allowedTags = '<p><br><strong><b><em><i><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><blockquote><code><pre><img><table><tr><th><td><figure><figcaption>';
        return strip_tags($html, $allowedTags);
    }
}
