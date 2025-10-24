<?php
// Configuration for your database
define('DB_HOST', 'localhost');
define('DB_NAME', 'biterate');
define('DB_USER', 'root');
define('DB_PASS', '');

/** @var PDO $pdo Global database connection object */
global $pdo;

// Create a new PDO instance for the database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
