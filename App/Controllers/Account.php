<?php
declare(strict_types=1);

namespace App\\Controllers;

class Account
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Account/index.php';
    }

    public function login(...$params): void
    {
        require APPROOT . '/App/Methods/Account/login.php';
    }

    public function register(...$params): void
    {
        require APPROOT . '/App/Methods/Account/register.php';
    }

    public function logout(...$params): void
    {
        require APPROOT . '/App/Methods/Account/logout.php';
    }

    public function profile(...$params): void
    {
        require APPROOT . '/App/Methods/Account/profile.php';
    }
}
