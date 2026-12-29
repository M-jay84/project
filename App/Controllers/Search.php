<?php
declare(strict_types=1);

namespace App\\Controllers;

class Search
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Search/index.php';
    }
}
