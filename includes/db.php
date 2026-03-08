<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'library_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Start session
session_start();

// Helper functions
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function check_admin_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}

function format_date($date) {
    if ($date == null || $date == '0000-00-00') {
        return 'N/A';
    }
    return date('d M Y', strtotime($date));
}

function get_total_books($conn) {
    $sql = "SELECT COUNT(*) as total FROM books";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function get_total_students($conn) {
    $sql = "SELECT COUNT(*) as total FROM students";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function get_issued_books_count($conn) {
    $sql = "SELECT COUNT(*) as total FROM issued_books WHERE status = 'issued'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function get_returned_books_count($conn) {
    $sql = "SELECT COUNT(*) as total FROM issued_books WHERE status = 'returned'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    return $row['total'];
}

function get_book_title($conn, $book_id) {
    $sql = "SELECT title FROM books WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['title'] ?? 'Unknown';
}

function get_student_name($conn, $student_id) {
    $sql = "SELECT name FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['name'] ?? 'Unknown';
}
?>
