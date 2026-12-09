<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Models\Analytics;
use App\Models\Post;

class DashboardController
{
    public function index(): void
    {
        $analytics = Analytics::getSummary();
        $postCount = Post::count();

        View::render('dashboard/index', [
            'analytics' => $analytics,
            'postCount' => $postCount
        ]);
    }
}
