<?php
declare(strict_types=1);

// Set APP_URL in the server environment when deploying outside local development.
return [
    'url' => rtrim((string) (getenv('APP_URL') ?: 'http://localhost/project/public'), '/'),
];
