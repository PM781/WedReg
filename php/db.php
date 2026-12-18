<?php
// These work for XAMPP. Change them to the host's details when uploading.
$dbHost = 'localhost';
$dbUser = 'root';
$dbPassword = '';
$dbName = 'wedding';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    reply(['message' => 'Could not connect to the database.'], 500);
}
