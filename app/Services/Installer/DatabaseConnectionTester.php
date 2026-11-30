<?php

namespace App\Services\Installer;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Tests MySQL credentials supplied through the installer
 * and optionally creates the target database.
 */
class DatabaseConnectionTester
{
    /**
     * PDO options applied to every installer connection attempt.
     *
     * @var array<int, int>
     */
    protected const PDO_OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ];

    /**
     * Verify the credentials, create the database when missing
     * and confirm the database is reachable.
     *
     * @param  array{host: string, port: int, database: string, username: string, password: ?string}  $config
     *
     * @throws RuntimeException With a human-readable reason on failure.
     */
    public function verify(array $config): void
    {
        $this->assertCredentialsWork($config['host'], $config['port'], $config['username'], $config['password']);

        $this->createDatabaseIfMissing($config, str_replace('`', '', $config['database']));

        $this->assertDatabaseReachable($config);
    }

    /**
     * Open a PDO connection to the MySQL server (server-level, no database).
     *
     * @throws RuntimeException
     */
    protected function assertCredentialsWork(string $host, int $port, string $username, ?string $password): void
    {
        $dsn = sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $host, $port);

        try {
            new PDO($dsn, $username, (string) $password, self::PDO_OPTIONS);
        } catch (PDOException $exception) {
            throw new RuntimeException(__('installer.environment.connection_failed', [
                'reason' => $exception->getMessage(),
            ]));
        }
    }

    /**
     * Create the target database when it does not exist yet.
     *
     * @param  array{host: string, port: int, database: string, username: string, password: ?string}  $config
     *
     * @throws RuntimeException
     */
    protected function createDatabaseIfMissing(array $config, string $database): void
    {
        try {
            $connection = $this->connect(
                sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $config['host'], $config['port']),
                $config['username'],
                $config['password'],
            );

            $connection->exec(
                sprintf(
                    'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
                    $database,
                ),
            );
        } catch (PDOException $exception) {
            throw new RuntimeException(__('installer.environment.database_creation_failed', [
                'reason' => $exception->getMessage(),
            ]));
        }
    }

    /**
     * Confirm the target database is reachable and usable.
     *
     * @param  array{host: string, port: int, database: string, username: string, password: ?string}  $config
     *
     * @throws RuntimeException
     */
    protected function assertDatabaseReachable(array $config): void
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config['host'],
            $config['port'],
            str_replace('`', '', $config['database']),
        );

        try {
            $this->connect($dsn, $config['username'], $config['password']);
        } catch (PDOException $exception) {
            throw new RuntimeException(__('installer.environment.connection_failed', [
                'reason' => $exception->getMessage(),
            ]));
        }
    }

    /**
     * Open a PDO connection with the installer defaults.
     *
     * @throws PDOException
     */
    protected function connect(string $dsn, string $username, ?string $password): PDO
    {
        return new PDO($dsn, $username, (string) $password, self::PDO_OPTIONS);
    }
}
