<?php
declare(strict_types=1);

/**
 * Database connection. Configure credentials with environment variables:
 * DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function database_connection(): mysqli
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = (int) (getenv('DB_PORT') ?: 3306);
    $name = getenv('DB_NAME') ?: 'hotel_landmark';
    $user = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD') ?: '';

    $connection = new mysqli($host, $user, $password, $name, $port);
    $connection->set_charset('utf8mb4');
    return $connection;
}
