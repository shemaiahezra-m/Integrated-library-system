<?php
declare(strict_types=1);

function getDatabaseConnection(): PDO
{
    $host = getenv('LIBRARY_DB_HOST') ?: '127.0.0.1';
    $port = getenv('LIBRARY_DB_PORT') ?: '3306';
    $name = getenv('LIBRARY_DB_NAME') ?: 'library_db';
    $user = getenv('LIBRARY_DB_USER') ?: 'root';
    $password = getenv('LIBRARY_DB_PASSWORD') ?: '';

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
