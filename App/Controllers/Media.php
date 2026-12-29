<?php
declare(strict_types=1);

namespace App\Controllers;

class Media
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Media/index.php';
    }

    public function view(...$params): void
    {
        require APPROOT . '/App/Methods/Media/view.php';
    }
}
