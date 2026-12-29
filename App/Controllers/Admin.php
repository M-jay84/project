<?php
declare(strict_types=1);

namespace App\\Controllers;

class Admin
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Admin/index.php';
    }

    public function login(...$params): void
    {
        require APPROOT . '/App/Methods/Admin/login.php';
    }

    public function logout(...$params): void
    {
        require APPROOT . '/App/Methods/Admin/logout.php';
    }

    public function dashboard(...$params): void
    {
        require APPROOT . '/App/Methods/Admin/dashboard.php';
    }

    public function settings(...$params): void
    {
        require APPROOT . '/App/Methods/Admin/settings.php';
    }
}
