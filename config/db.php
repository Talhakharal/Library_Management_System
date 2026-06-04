<?php
/**
 * Database connection (MySQLi).
 *
 * Update the credentials below to match your XAMPP / MySQL setup.
 * By default XAMPP uses user "root" with an empty password.
 */

// ---- Database configuration ----
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'library_db');

// Application settings
define('FINE_PER_DAY', 10);   // Fine charged per day for late returns (currency units)
define('LOAN_DAYS', 14);      // Default number of days a book can be borrowed

// Create the connection using MySQLi.
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Stop execution and show a friendly message if the connection fails.
if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

// Ensure proper UTF-8 handling.
$conn->set_charset('utf8mb4');
