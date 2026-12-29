<?php
declare(strict_types=1);

namespace App\Controllers;

class Topic
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Topic/index.php';
    }

    public function view(...$params): void
    {
        require APPROOT . '/App/Methods/Topic/view.php';
    }
}
