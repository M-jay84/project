<?php
declare(strict_types=1);

namespace App\\Controllers;

class Donation
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Donation/index.php';
    }

    public function success(...$params): void
    {
        require APPROOT . '/App/Methods/Donation/success.php';
    }

    public function cancel(...$params): void
    {
        require APPROOT . '/App/Methods/Donation/cancel.php';
    }
}
