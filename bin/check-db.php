<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found.\n");
}

require_once dirname(__DIR__) . '/App/Libs/DB.php';

try {
    $result = \App\Libs\DB::fetch('SELECT 1 AS connected');

    if (($result['connected'] ?? null) != 1) {
        throw new RuntimeException('The database did not return the expected health-check result.');
    }

    echo "Database connection: OK" . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, 'Database connection: FAILED - ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
