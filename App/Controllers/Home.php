<?php
declare(strict_types=1);

namespace App\Controllers;

class Home
{
    public function index(): void
    {
        require APPROOT . '/App/Methods/Home/index.php';
    }

    public function about(): void
    {
        require APPROOT . '/App/Methods/Home/about.php';
    }

    public function contact(): void
    {
        require APPROOT . '/App/Methods/Home/contact.php';
    }
}
