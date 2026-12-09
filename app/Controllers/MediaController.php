<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use App\Core\Auth;
use App\Models\Media;

class MediaController
{
    public function index(): void
    {
        $mediaList = Media::all();
        View::render('media/index', ['mediaList' => $mediaList]);
    }

    public function upload(): void
    {
        if (!empty($_FILES['file'])) {
            $file = $_FILES['file'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];
                if (in_array(strtolower($ext), $allowed)) {
                    $filename = uniqid('media_') . '.' . $ext;
                    $uploadDir = __DIR__ . '/../../public/uploads/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $destination = $uploadDir . $filename;
                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        Media::create([
                            'name' => $file['name'],
                            'filename' => $filename,
                            'mime_type' => $file['type'],
                            'size' => $file['size'],
                            'path' => 'uploads/' . $filename,
                            'alt_text' => $_POST['alt_text'] ?? '',
                            'uploader_id' => Auth::id()
                        ]);
                    }
                }
            }
        }
        header('Location: /media');
        exit;
    }

    public function delete(string $id): void
    {
        Media::delete((int)$id);
        header('Location: /media');
        exit;
    }
}
