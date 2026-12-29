<?php
declare(strict_types=1);

namespace App\\Controllers;

class Sitemap
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Sitemap/index.php';
    }
}
