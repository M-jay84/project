<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Kids';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/kids.css')) ?>">
</head>
<body class="kids-site">
    <header>
        <a href="<?= e(url('kids')) ?>">Kids Home</a>
    </header>
    <main>
        <?= $content ?>
    </main>
    <footer>
        <p>&copy; <?= date('Y') ?> Our Website</p>
    </footer>
</body>
</html>
