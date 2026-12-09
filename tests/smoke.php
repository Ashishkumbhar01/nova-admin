<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\User;
use App\Models\Post;
use App\Models\Analytics;
use App\Core\Router;

echo "Running Nova Admin Smoke Tests...\n";

// Test DB Connection
$db = Database::getConnection();
assert($db !== null, 'Database connection failed');

// Test User lookup
$user = Database::fetchOne("SELECT * FROM users WHERE email = ?", ['admin@nova.test']);
assert($user !== null, 'Admin user seeding failed');
assert($user['email'] === 'admin@nova.test', 'Admin email mismatch');

// Test Analytics recording
Analytics::record('/dashboard', '127.0.0.1', 'US');
$summary = Analytics::getSummary();
assert($summary['total_views'] > 0, 'Analytics recording failed');

// Test Post creation and retrieval
$postId = Post::create([
    'title' => 'Test Post',
    'slug' => 'test-post-' . time(),
    'content' => '<p>Hello World</p>',
    'excerpt' => 'Test excerpt',
    'status' => 'published',
    'author_id' => $user['id']
]);
assert($postId > 0, 'Post creation failed');

$post = Post::find($postId);
assert($post !== null && $post['title'] === 'Test Post', 'Post retrieval failed');

echo "All Nova Admin Smoke Tests passed successfully!\n";
