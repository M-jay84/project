<?php
declare(strict_types=1);

define('APPROOT', dirname(__DIR__));
define('URLROOT', 'http://localhost/project/public');

// Development database settings. Move credentials outside the web root
// and use environment-specific values before production deployment.
define('DB_HOST', 'localhost');
define('DB_USER', 'tester');
define('DB_PASS', 'testing123');
define('DB_NAME', 'shop');
define('DB_CHAR', 'utf8mb4');

spl_autoload_register(static function (string $className): void {
    $prefix = 'App\\';
    if (strncmp($className, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $filename = APPROOT . '/App/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($filename)) {
        require_once $filename;
    }
});
