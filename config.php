<?php
// config.php - Database Configuration File
// This file connects your PHP code to MySQL database

// ==========================================
// DATABASE CREDENTIALS (Change these!)
// ==========================================

define('DB_HOST', 'localhost');           // Database server address
define('DB_PORT', '8889');                // MAMP default port (3306 for MAMP PRO)
define('DB_NAME', 'my_project_db');       // ⚠️ CHANGE THIS to your database name
define('DB_USER', 'root');                // MAMP default username
define('DB_PASS', 'root');                // MAMP default password

// ==========================================
// CREATE DATABASE CONNECTION
// ==========================================

try {
    // Build connection string (DSN = Data Source Name)
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    // Create PDO connection object
    // This $pdo variable will be used in ALL your other PHP files
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    
    // Set error mode to throw exceptions (easier to catch errors)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array (easier to work with)
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Connection successful! (no message shown, but connection is ready)
    
} catch(PDOException $e) {
    // If connection fails, stop everything and show error
    die("Connection Failed: " . $e->getMessage());
}

// Now $pdo is ready to use in any file that includes this config.php!
?>