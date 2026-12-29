<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Home';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
    <header>
        <a href="<?= e(url()) ?>">Home</a>
        <nav>
            <a href="<?= e(url('article')) ?>">Articles</a>
            <a href="<?= e(url('topic')) ?>">Topics</a>
            <a href="<?= e(url('book')) ?>">Books</a>
            <a href="<?= e(url('kids')) ?>">Kids</a>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <footer>
        <p>&copy; <?= date('Y') ?> Our Website</p>
    </footer>
</body>
</html>
