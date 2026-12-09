<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\User;

echo "Running migrations and seeding database...\n";

$schemaSql = file_get_contents(__DIR__ . '/schema.sql');
$db = Database::getConnection();

// Execute schema
$db->exec($schemaSql);

// Seed default admin user if not exists
$admin = Database::fetchOne("SELECT * FROM users WHERE email = ?", ['admin@nova.test']);
if (!$admin) {
    User::create('Admin User', 'admin@nova.test', 'password123', 'admin');
    echo "Created default admin user: admin@nova.test / password123\n";
} else {
    echo "Admin user already exists.\n";
}

echo "Database migration & seeding completed successfully.\n";
