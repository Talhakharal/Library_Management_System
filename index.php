<?php
/**
 * Entry point: send visitors to the admin login (or dashboard if already
 * authenticated).
 */
session_start();
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
} else {
    header('Location: admin/login.php');
}
exit;
