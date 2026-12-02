<?php
// config/database.php — database connection (PDO).
//
// config.example.php-style note:
//   Copy these environment variables into your server / hosting control
//   panel (or a local .env loader) instead of editing this file with
//   real credentials. NEVER commit real credentials to source control.
//     DB_HOST  e.g. localhost            (InfinityFree: a MySQL host name)
//     DB_NAME  e.g. nursery_agro        (InfinityFree: your database name)
//     DB_USER  e.g. root                (InfinityFree: your database user)
//     DB_PASS  e.g.    (InfinityFree: your database password)
//   When no environment variables are set, the local defaults below are
//   used so the project runs out of the box on XAMPP / WAMP.

declare(strict_types=1);

$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_PORT = getenv('DB_PORT') ?: '3306';
$DB_NAME = getenv('DB_NAME') ?: 'nursery_agro';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_SSL  = getenv('DB_SSL');

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

$isRemote = !in_array($DB_HOST, ['localhost', '127.0.0.1'], true);
if ($DB_SSL === 'true' || ($DB_SSL !== 'false' && $isRemote)) {
    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    $sslCa = getenv('DB_SSL_CA');
    if ($sslCa) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
    }
}

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        $options
    );
} catch (PDOException $e) {
    // Show a generic message only — never expose connection details.
    http_response_code(500);
    die('Database connection failed. Please check the database setup in the README and try again.');
}
