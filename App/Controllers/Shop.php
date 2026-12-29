<?php
declare(strict_types=1);

namespace App\\Controllers;

class Shop
{
    public function index(...$params): void
    {
        require APPROOT . '/App/Methods/Shop/index.php';
    }

    public function product(...$params): void
    {
        require APPROOT . '/App/Methods/Shop/product.php';
    }

    public function cart(...$params): void
    {
        require APPROOT . '/App/Methods/Shop/cart.php';
    }

    public function checkout(...$params): void
    {
        require APPROOT . '/App/Methods/Shop/checkout.php';
    }
}
