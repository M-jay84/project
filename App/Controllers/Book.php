<?php
declare(strict_types=1);

namespace App\Controllers;

class Book
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Book/index.php';
    }

    public function view(...$params): void
    {
        require APPROOT . '/App/Methods/Book/view.php';
    }
}
