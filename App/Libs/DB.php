<?php
declare(strict_types=1);

namespace App\Libs;

use PDO;
use PDOException;
use RuntimeException;

final class DB
{
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function instance(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHAR;

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $exception) {
                // Keep connection details out of the page shown to visitors.
                throw new RuntimeException('The database connection is currently unavailable.', 0, $exception);
            }
        }

        return self::$instance;
    }

    /**
     * Prepare and execute a query. Use placeholders for all variable values.
     */
    public static function run(string $sql, array $args = []): \PDOStatement
    {
        $statement = self::instance()->prepare($sql);
        $statement->execute($args);

        return $statement;
    }

    public static function lastInsertId(): string|false
    {
        return self::instance()->lastInsertId();
    }

    public static function beginTransaction(): bool
    {
        return self::instance()->beginTransaction();
    }

    public static function commit(): bool
    {
        return self::instance()->commit();
    }

    public static function rollBack(): bool
    {
        return self::instance()->rollBack();
    }
}
