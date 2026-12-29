<?php
declare(strict_types=1);
namespace App\Controllers;
class Admin
{
    public function index(): void { require APPROOT . '/App/Methods/Admin/index.php'; }
    public function users(): void { require APPROOT . '/App/Methods/Admin/users.php'; }
    public function createUser(): void { require APPROOT . '/App/Methods/Admin/createUser.php'; }
    public function toggleUser($id): void { require APPROOT . '/App/Methods/Admin/toggleUser.php'; }
    public function audit(): void { require APPROOT . '/App/Methods/Admin/audit.php'; }
}
