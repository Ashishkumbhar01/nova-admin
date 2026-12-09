<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Core\Auth;
use App\Models\Post;
use App\Models\SEO;

class PostController
{
    public function index(): void
    {
        $posts = Post::all();
        View::render('posts/index', ['posts' => $posts]);
    }

    public function create(): void
    {
        View::render('posts/form', ['post' => null, 'seo' => null]);
    }

    public function store(): void
    {
        $data = $_POST;
        $data['author_id'] = Auth::id();
        $id = Post::create($data);

        if (!empty($_POST['seo'])) {
            SEO::save('post', $id, $_POST['seo']);
        }

        header('Location: /posts');
        exit;
    }

    public function edit(string $id): void
    {
        $post = Post::find((int)$id);
        $seo = SEO::getFor('post', (int)$id);
        View::render('posts/form', ['post' => $post, 'seo' => $seo]);
    }

    public function update(string $id): void
    {
        $postId = (int)$id;
        Post::update($postId, $_POST);

        if (!empty($_POST['seo'])) {
            SEO::save('post', $postId, $_POST['seo']);
        }

        header('Location: /posts');
        exit;
    }

    public function delete(string $id): void
    {
        Post::delete((int)$id);
        header('Location: /posts');
        exit;
    }
}
