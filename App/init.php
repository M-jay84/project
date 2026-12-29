<?php

// DB Details
define('DB_HOST', 'localhost');
define('DB_USER', 'tester');
define('DB_PASS', 'testing123');
define('DB_NAME', 'shop');
define('DB_CHAR', 'utf8mb4');
// URL Root
define('URLROOT', 'http://localhost/project/public');
// App Root
define('APPROOT', '../');

// Autoload Classes By Nmanespace
spl_autoload_register(function ($className) {
    $filename = APPROOT . DIRECTORY_SEPARATOR . str_replace('\\', '/', $className) . '.php';
    if (file_exists($filename)) {
        require_once($filename);
    }
});