<?php
declare(strict_types=1);

namespace App\Core;

class Security
{
    public static function csrfToken(): string
    {
        Auth::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        Auth::startSession();
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function csrfField(): string
    {
        $token = self::csrfToken();
        return '<input type="hidden" name="csrf_token" value="' . View::e($token) . '">';
    }

    public static function csrfMiddleware(): callable
    {
        return function() {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
                if (!self::verifyCsrf($token)) {
                    http_response_code(419);
                    echo "<h1>419 Page Expired / Invalid CSRF Token</h1>";
                    return false;
                }
            }
            return true;
        };
    }
}
