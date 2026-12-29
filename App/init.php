<?php
declare(strict_types=1);

define('APPROOT', dirname(__DIR__));

$appConfig = require APPROOT . '/App/Config/app.php';
define('URLROOT', $appConfig['url']);

$dbConfig = require APPROOT . '/App/Config/database.php';
define('DB_HOST', $dbConfig['host']);
define('DB_USER', $dbConfig['user']);
define('DB_PASS', $dbConfig['pass']);
define('DB_NAME', $dbConfig['name']);
define('DB_CHAR', $dbConfig['charset']);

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

// Set safe session-cookie defaults before starting the session.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

require_once APPROOT . '/App/Helpers/functions.php';
