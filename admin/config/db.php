<?php
/*
  Database config (no secrets committed).
  Priority:
  - PEACE_DB_* env vars
  - Laravel-style DB_* env vars
*/

$host = getenv('PEACE_DB_HOST') ?: (getenv('DB_HOST') ?: 'localhost');
$dbname = getenv('PEACE_DB_NAME') ?: (getenv('DB_DATABASE') ?: '');
$username = getenv('PEACE_DB_USER') ?: (getenv('DB_USERNAME') ?: '');
$password = getenv('PEACE_DB_PASS') ?: (getenv('DB_PASSWORD') ?: '');

if ($dbname === '' || $username === '') {
    die("Database credentials missing. Set PEACE_DB_HOST/PEACE_DB_NAME/PEACE_DB_USER/PEACE_DB_PASS (or DB_*).");
}

/* Create connection */
$conn = mysqli_connect($host, $username, $password, $dbname);

/* Check connection */
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/* Set charset for security */
mysqli_set_charset($conn, "utf8mb4");
?>
