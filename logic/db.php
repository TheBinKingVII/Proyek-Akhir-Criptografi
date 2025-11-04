<?php
// Database connection using mysqli (MySQL)
// Adjust credentials if needed for your environment

declare(strict_types=1);

$DB_HOST = 'localhost';
$DB_NAME = 'khatorbank';
$DB_USER = 'root';
$DB_PASS = '';

$mysqli = mysqli_init();
$mysqli->options(MYSQLI_OPT_INT_AND_FLOAT_NATIVE, 1);

if (!$mysqli->real_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME)) {
    http_response_code(500);
    echo 'Database connection failed.';
    exit;
}

// Ensure utf8mb4
$mysqli->set_charset('utf8mb4');


