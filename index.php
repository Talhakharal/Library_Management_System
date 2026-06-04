<?php
/**
 * Library Management System - Home Page
 * Redirects to login or dashboard based on session
 */
require_once 'config/db.php';

// If admin is logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}

// Otherwise redirect to login
header("Location: login.php");
exit();
?>
