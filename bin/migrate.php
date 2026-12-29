<?php
declare(strict_types=1);

use App\Libs\DB;
use PDO;
use RuntimeException;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found.\n");
}

require_once dirname(__DIR__) . '/App/Libs/DB.php';

try {
    $pdo = \\App\\Libs\\DB::instance();

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS schema_migrations (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            migration VARCHAR(255) NOT NULL,
            checksum CHAR(64) NOT NULL,
            applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_schema_migrations_name (migration)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    );

    $migrationDirectory = dirname(__DIR__) . '/database/migrations';
    $migrationFiles = glob($migrationDirectory . '/*.sql');

    if ($migrationFiles === false || $migrationFiles === []) {
        throw new RuntimeException('No SQL migration files were found.');
    }

    sort($migrationFiles, SORT_STRING);

    foreach ($migrationFiles as $migrationFile) {
        $migrationName = basename($migrationFile);
        $sql = file_get_contents($migrationFile);

        if ($sql === false) {
            throw new RuntimeException('Could not read migration: ' . $migrationName);
        }

        $checksum = hash('sha256', $sql);
        $check = $pdo->prepare(
            'SELECT checksum FROM schema_migrations WHERE migration = :migration LIMIT 1'
        );
        $check->execute(['migration' => $migrationName]);
        $existingChecksum = $check->fetchColumn();

        if (is_string($existingChecksum)) {
            if (!hash_equals($existingChecksum, $checksum)) {
                throw new RuntimeException(
                    'An applied migration has been changed: ' . $migrationName
                    . '. Create a new migration instead of editing an applied one.'
                );
            }

            echo '[skip] ' . $migrationName . PHP_EOL;
            continue;
        }

        echo '[run]  ' . $migrationName . PHP_EOL;

        // Migration files use ordinary SQL statements and do not contain
        // stored procedures or semicolons inside string literals.
        $statements = explode(';', $sql);

        foreach ($statements as $statement) {
            $statement = trim($statement);

            if ($statement !== '') {
                $pdo->exec($statement);
            }
        }

        $record = $pdo->prepare(
            'INSERT INTO schema_migrations (migration, checksum) '
            . 'VALUES (:migration, :checksum)'
        );
        $record->execute([
            'migration' => $migrationName,
            'checksum' => $checksum,
        ]);

        echo '[done] ' . $migrationName . PHP_EOL;
    }

    echo 'Database migrations completed.' . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migration failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
