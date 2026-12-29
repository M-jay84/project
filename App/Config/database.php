<?php
declare(strict_types=1);

// Set these environment variables on the server in production.
// The fallback values are for the existing local development setup only.
return [
    'host' => (string) (getenv('DB_HOST') ?: 'localhost'),
    'user' => (string) (getenv('DB_USER') ?: 'tester'),
    'pass' => (string) (getenv('DB_PASS') ?: 'testing123'),
    'name' => (string) (getenv('DB_NAME') ?: 'shop'),
    'charset' => (string) (getenv('DB_CHAR') ?: 'utf8mb4'),
];
