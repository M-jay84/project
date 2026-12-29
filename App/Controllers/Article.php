<?php
declare(strict_types=1);

namespace App\Controllers;

class Article
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Article/index.php';
    }

    public function view(...$params): void
    {
        require APPROOT . '/App/Methods/Article/view.php';
    }
}
