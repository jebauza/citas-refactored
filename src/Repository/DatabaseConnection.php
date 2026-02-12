<?php

declare(strict_types=1);

namespace Repository;

use mysqli;
use RuntimeException;

final class DatabaseConnection
{
    private static ?mysqli $instance = null;

    public static function get(): mysqli
    {
        if (self::$instance === null) {
            self::$instance = self::create();
        }

        return self::$instance;
    }

    private static function create(): mysqli
    {
        $host = getenv('DB_HOST') ?: 'localhost';
        $username = getenv('DB_USERNAME') ?: 'root';
        $password = getenv('DB_PASSWORD') ?: '';
        $database = getenv('DB_DATABASE') ?: 'clinica';

        $connection = new mysqli($host, $username, $password, $database);

        if ($connection->connect_error) {
            throw new RuntimeException('Could not connect to database: ' . $connection->connect_error);
        }

        return $connection;
    }
}