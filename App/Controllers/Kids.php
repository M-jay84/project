<?php
declare(strict_types=1);

namespace App\\Controllers;

class Kids
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Kids/index.php';
    }

    public function article(...$params): void
    {
        require APPROOT . '/App/Methods/Kids/article.php';
    }

    public function book(...$params): void
    {
        require APPROOT . '/App/Methods/Kids/book.php';
    }

    public function video(...$params): void
    {
        require APPROOT . '/App/Methods/Kids/video.php';
    }
}
