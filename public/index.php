<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Auth;
use App\Core\Security;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\PostController;
use App\Controllers\PageController;
use App\Controllers\MediaController;
use App\Models\Analytics;

// Record analytics visit
try {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    if (!str_starts_with($uri, '/uploads') && !str_starts_with($uri, '/login')) {
        Analytics::record($uri, $ip);
    }
} catch (\Throwable $e) {
    // Ignore analytics record failure if DB not migrated yet
}

$router = new Router();

// Auth routes
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login'], [Security::csrfMiddleware()]);
$router->get('/logout', [AuthController::class, 'logout']);

// Admin routes (Protected by Auth middleware & CSRF middleware)
$authMiddleware = Auth::middleware();
$csrfMiddleware = Security::csrfMiddleware();

$router->get('/dashboard', [DashboardController::class, 'index'], [$authMiddleware]);

$router->get('/posts', [PostController::class, 'index'], [$authMiddleware]);
$router->get('/posts/create', [PostController::class, 'create'], [$authMiddleware]);
$router->post('/posts/store', [PostController::class, 'store'], [$authMiddleware, $csrfMiddleware]);
$router->get('/posts/edit/{id}', [PostController::class, 'edit'], [$authMiddleware]);
$router->post('/posts/update/{id}', [PostController::class, 'update'], [$authMiddleware, $csrfMiddleware]);
$router->get('/posts/delete/{id}', [PostController::class, 'delete'], [$authMiddleware]);

$router->get('/pages', [PageController::class, 'index'], [$authMiddleware]);
$router->get('/pages/create', [PageController::class, 'create'], [$authMiddleware]);
$router->post('/pages/store', [PageController::class, 'store'], [$authMiddleware, $csrfMiddleware]);
$router->get('/pages/edit/{id}', [PageController::class, 'edit'], [$authMiddleware]);
$router->post('/pages/update/{id}', [PageController::class, 'update'], [$authMiddleware, $csrfMiddleware]);
$router->get('/pages/delete/{id}', [PageController::class, 'delete'], [$authMiddleware]);

$router->get('/media', [MediaController::class, 'index'], [$authMiddleware]);
$router->post('/media/upload', [MediaController::class, 'upload'], [$authMiddleware, $csrfMiddleware]);
$router->get('/media/delete/{id}', [MediaController::class, 'delete'], [$authMiddleware]);

// Root redirect
$router->get('/', function() {
    if (Auth::check()) {
        header('Location: /dashboard');
    } else {
        header('Location: /login');
    }
    exit;
});

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$router->dispatch($method, $uri);
