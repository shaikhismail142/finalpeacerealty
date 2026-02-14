<?php
// Utility for generating password hashes.
// Usage (example): /admin/hash_pswd.php?password=CHANGE_ME
$raw = isset($_GET['password']) ? (string)$_GET['password'] : 'CHANGE_ME';
echo password_hash($raw, PASSWORD_DEFAULT);
