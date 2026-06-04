<?php
/**
 * Database Configuration
 * Library Management System
 * 
 * This file handles the MySQL database connection
 * and starts the session for authentication.
 */

// Database credentials
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'library_db';

// Create connection using mysqli
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Start session for authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fine rate per day (in currency units)
define('FINE_PER_DAY', 10);

// Loan period in days
define('LOAN_PERIOD_DAYS', 14);

/**
 * Sanitize user input
 */
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Check if admin is logged in, redirect to login if not
 */
function check_admin_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: ../login.php");
        exit();
    }
}

/**
 * Format date for display
 */
function format_date($date) {
    if ($date == null || $date == '0000-00-00') {
        return 'N/A';
    }
    return date('d M Y', strtotime($date));
}

/**
 * Calculate fine based on due date and return date
 * Fine = FINE_PER_DAY * number of overdue days
 */
function calculate_fine($due_date, $return_date = null) {
    $due = new DateTime($due_date);
    $returned = $return_date ? new DateTime($return_date) : new DateTime();
    
    if ($returned > $due) {
        $diff = $due->diff($returned);
        return $diff->days * FINE_PER_DAY;
    }
    return 0;
}

/**
 * Get total count of books
 */
function get_total_books($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM books");
    return $result->fetch_assoc()['total'];
}

/**
 * Get total count of students
 */
function get_total_students($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM students");
    return $result->fetch_assoc()['total'];
}

/**
 * Get count of currently issued books
 */
function get_issued_books_count($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM issued_books WHERE status = 'issued'");
    return $result->fetch_assoc()['total'];
}

/**
 * Get count of returned books
 */
function get_returned_books_count($conn) {
    $result = $conn->query("SELECT COUNT(*) as total FROM issued_books WHERE status = 'returned'");
    return $result->fetch_assoc()['total'];
}
?>
