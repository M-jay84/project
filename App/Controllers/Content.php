<?php
declare(strict_types=1);
namespace App\Controllers;
class Content
{
    public function index(): void { require APPROOT . '/App/Methods/Content/index.php'; }
    public function create(): void { require APPROOT . '/App/Methods/Content/form.php'; }
    public function edit($id): void { require APPROOT . '/App/Methods/Content/form.php'; }
    public function save(): void { require APPROOT . '/App/Methods/Content/save.php'; }
    public function action($id, $action): void { require APPROOT . '/App/Methods/Content/action.php'; }
    public function preview($id): void { require APPROOT . '/App/Methods/Content/preview.php'; }
    public function history($id): void { require APPROOT . '/App/Methods/Content/history.php'; }
    public function duplicate($id): void { require APPROOT . '/App/Methods/Content/duplicate.php'; }
}
