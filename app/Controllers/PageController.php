<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Core\Auth;
use App\Models\Page;

class PageController
{
    public function index(): void
    {
        $pages = Page::all();
        View::render('pages/index', ['pages' => $pages]);
    }

    public function create(): void
    {
        View::render('pages/form', ['page' => null]);
    }

    public function store(): void
    {
        $data = $_POST;
        $data['author_id'] = Auth::id();
        Page::create($data);
        header('Location: /pages');
        exit;
    }

    public function edit(string $id): void
    {
        $page = Page::find((int)$id);
        View::render('pages/form', ['page' => $page]);
    }

    public function update(string $id): void
    {
        Page::update((int)$id, $_POST);
        header('Location: /pages');
        exit;
    }

    public function delete(string $id): void
    {
        Page::delete((int)$id);
        header('Location: /pages');
        exit;
    }
}
