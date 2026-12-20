<?php
/**
 * BMDS database connection.
 * XAMPP defaults are used locally; environment variables can override them.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('BMDS_DB_HOST') ?: 'localhost';
$username = getenv('BMDS_DB_USER') ?: 'root';
$password = getenv('BMDS_DB_PASSWORD') ?: '';
$database = getenv('BMDS_DB_NAME') ?: 'bmds_db';

try {
    $conn = new mysqli($host, $username, $password, $database);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('BMDS database connection error: ' . $exception->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check that MySQL is running and review config/db.php.');
}
