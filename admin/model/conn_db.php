<?php
// ==============================
// Database Configuration
// ==============================

// Priority:
// - PEACE_DB_* env vars
// - Laravel-style DB_* env vars
$db_host = getenv('PEACE_DB_HOST') ?: (getenv('DB_HOST') ?: 'localhost');
$db_user = getenv('PEACE_DB_USER') ?: (getenv('DB_USERNAME') ?: '');
$db_pass = getenv('PEACE_DB_PASS') ?: (getenv('DB_PASSWORD') ?: '');
$db_name = getenv('PEACE_DB_NAME') ?: (getenv('DB_DATABASE') ?: '');

if ($db_name === '' || $db_user === '') {
    die("Database credentials missing. Set PEACE_DB_HOST/PEACE_DB_NAME/PEACE_DB_USER/PEACE_DB_PASS (or DB_*).");
}

// ==============================
// Create Connection
// ==============================

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// ==============================
// Check Connection
// ==============================

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: set charset (important)
mysqli_set_charset($conn, "utf8mb4");
?>
