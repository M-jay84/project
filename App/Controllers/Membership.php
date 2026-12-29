<?php
declare(strict_types=1);

namespace App\\Controllers;

class Membership
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Membership/index.php';
    }

    public function join(...$params): void
    {
        require APPROOT . '/App/Methods/Membership/join.php';
    }

    public function cancel(...$params): void
    {
        require APPROOT . '/App/Methods/Membership/cancel.php';
    }
}
