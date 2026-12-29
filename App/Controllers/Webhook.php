<?php
declare(strict_types=1);

namespace App\\Controllers;

class Webhook
{
    public function stripe(...$params): void
    {
        require APPROOT . '/App/Methods/Webhook/stripe.php';
    }
}
