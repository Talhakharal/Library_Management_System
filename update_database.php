<?php
// Database Update Script
// This script will add the missing columns to the admin table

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

echo "<h3>Database Update Script</h3>";
echo "<p>Updating admin table structure...</p>";

// Check if email column exists
$check_email = "SHOW COLUMNS FROM admin LIKE 'email'";
$result = $conn->query($check_email);

if ($result->num_rows == 0) {
    // Add missing columns
    $sql = "ALTER TABLE admin 
            ADD COLUMN email VARCHAR(255) DEFAULT NULL,
            ADD COLUMN phone VARCHAR(20) DEFAULT NULL,
            ADD COLUMN full_name VARCHAR(255) DEFAULT NULL,
            ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Successfully added new columns to admin table</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding columns: " . $conn->error . "</p>";
        exit();
    }
} else {
    echo "<p style='color: blue;'>ℹ Columns already exist in admin table</p>";
}

// Update admin data
$update_sql = "UPDATE admin SET 
               email = 'admin@library.com', 
               phone = '+1234567890', 
               full_name = 'System Administrator' 
               WHERE username = 'admin'";

if ($conn->query($update_sql) === TRUE) {
    echo "<p style='color: green;'>✓ Successfully updated admin data</p>";
} else {
    echo "<p style='color: red;'>✗ Error updating admin data: " . $conn->error . "</p>";
}

// Verify the update
$verify_sql = "SELECT * FROM admin WHERE username = 'admin'";
$result = $conn->query($verify_sql);

if ($result->num_rows > 0) {
    $admin = $result->fetch_assoc();
    echo "<h4>Updated Admin Information:</h4>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Username</th><td>" . htmlspecialchars($admin['username']) . "</td></tr>";
    echo "<tr><th>Email</th><td>" . htmlspecialchars($admin['email']) . "</td></tr>";
    echo "<tr><th>Phone</th><td>" . htmlspecialchars($admin['phone']) . "</td></tr>";
    echo "<tr><th>Full Name</th><td>" . htmlspecialchars($admin['full_name']) . "</td></tr>";
    echo "</table>";
}

echo "<h3>Database Update Complete!</h3>";
echo "<p><a href='admin/login.php'>Go to Login Page</a></p>";
echo "<p><a href='admin/profile.php'>Test Profile Page</a></p>";

$conn->close();
?>
