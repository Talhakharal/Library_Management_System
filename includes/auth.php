<?php
/**
 * Session guard.
 *
 * Include this at the top of every protected admin page. It starts the
 * session (if needed) and redirects unauthenticated users to the login page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_id'])) {
    // Not logged in -> send to login page.
    header('Location: login.php');
    exit;
}

/**
 * Small helper to safely escape output for HTML.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Store a one-time flash message that is rendered by header.php on the
 * next page load. $type maps to a Bootstrap alert colour (success, danger…).
 */
function set_flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
