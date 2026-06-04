<?php
/**
 * Logout: destroy the session and return to the login page.
 */
session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
