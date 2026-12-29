<?php
declare(strict_types=1);

// Configure these values as server environment variables.
// Never commit production credentials or place secrets in the public web root.
return [
    'host' => (string) (getenv('DB_HOST') ?: '127.0.0.1'),
    'user' => (string) (getenv('DB_USER') ?: ''),
    'pass' => (string) (getenv('DB_PASS') ?: ''),
    'name' => (string) (getenv('DB_NAME') ?: ''),
    'charset' => (string) (getenv('DB_CHAR') ?: 'utf8mb4'),
];
