<?php
declare(strict_types=1);

namespace App\Libs;

use PDO;
use PDOException;
use PDOStatement;
use RuntimeException;
use Throwable;

final class DB
{
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    /**
     * Return the shared PDO connection.
     *
     * The configuration is loaded from App/Config/database.php, which reads
     * credentials from environment variables. An optional array is accepted
     * to make isolated tests possible without changing application config.
     *
     * @param array<string, mixed>|null $config
     */
    public static function instance(?array $config = null): PDO
    {
        if ($config !== null) {
            return self::connect($config);
        }

        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $configFile = dirname(__DIR__) . '/Config/database.php';

        if (!is_file($configFile)) {
            throw new RuntimeException('Database configuration file is missing.');
        }

        $config = require $configFile;

        if (!is_array($config)) {
            throw new RuntimeException('Database configuration must return an array.');
        }

        self::$instance = self::connect($config);

        return self::$instance;
    }

    /**
     * Alias that makes the connection's purpose explicit.
     */
    public static function connection(): PDO
    {
        return self::instance();
    }

    /**
     * Prepare and execute a query. Always bind variable values.
     *
     * @param array<int|string, mixed> $args
     */
    public static function run(string $sql, array $args = []): PDOStatement
    {
        $statement = self::instance()->prepare($sql);
        $statement->execute($args);

        return $statement;
    }

    /**
     * Fetch one row or null when no row matches.
     *
     * @param array<int|string, mixed> $args
     * @return array<string, mixed>|null
     */
    public static function fetch(string $sql, array $args = []): ?array
    {
        $row = self::run($sql, $args)->fetch();

        return is_array($row) ? $row : null;
    }

    /**
     * Fetch all matching rows.
     *
     * @param array<int|string, mixed> $args
     * @return array<int, array<string, mixed>>
     */
    public static function fetchAll(string $sql, array $args = []): array
    {
        return self::run($sql, $args)->fetchAll();
    }

    /**
     * Execute an INSERT and return its generated ID.
     *
     * @param array<int|string, mixed> $args
     */
    public static function insert(string $sql, array $args = []): string|false
    {
        self::run($sql, $args);

        return self::instance()->lastInsertId();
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

    /**
     * Run a callback in a transaction and roll back if it throws.
     *
     * @template T
     * @param callable(PDO): T $callback
     * @return T
     */
    public static function transaction(callable $callback): mixed
    {
        $pdo = self::instance();
        $pdo->beginTransaction();

        try {
            $result = $callback($pdo);
            $pdo->commit();

            return $result;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }

    public static function disconnect(): void
    {
        self::$instance = null;
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function connect(array $config): PDO
    {
        $host = trim((string) ($config['host'] ?? ''));
        $database = trim((string) ($config['name'] ?? ''));
        $username = (string) ($config['user'] ?? '');
        $password = (string) ($config['pass'] ?? '');
        $charset = trim((string) ($config['charset'] ?? 'utf8mb4'));

        if ($host === '' || $database === '' || $username === '') {
            throw new RuntimeException(
                'Database configuration is incomplete. Set DB_HOST, DB_NAME and DB_USER.'
            );
        }

        if (!preg_match('/^[a-zA-Z0-9_]+$/', $charset)) {
            throw new RuntimeException('The configured database charset is invalid.');
        }

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $host,
            $database,
            $charset
        );

        try {
            return new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
                PDO::ATTR_PERSISTENT => false,
            ]);
        } catch (PDOException $exception) {
            throw new RuntimeException(
                'The database connection is currently unavailable.',
                0,
                $exception
            );
        }
    }
}
