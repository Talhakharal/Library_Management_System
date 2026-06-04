<?php
/**
 * Shared page header.
 *
 * Expects an optional $pageTitle variable to be set before inclusion.
 * Opens the HTML document, loads Bootstrap + custom CSS, and begins the
 * admin layout wrapper. The matching closing markup lives in footer.php.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Library Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom styles -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="admin-content">
        <!-- Top navbar -->
        <nav class="navbar navbar-expand topbar shadow-sm">
            <div class="container-fluid">
                <button class="btn btn-light d-md-none me-2" id="sidebarToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <span class="navbar-brand mb-0 h1"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></span>
                <div class="ms-auto dropdown">
                    <a class="btn btn-light dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin', ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main page content begins -->
        <main class="page-body p-4">
        <?php
        // Render and clear any one-time flash message.
        if (!empty($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            $type = htmlspecialchars($flash['type'] ?? 'info', ENT_QUOTES, 'UTF-8');
            $msg  = htmlspecialchars($flash['msg'] ?? '', ENT_QUOTES, 'UTF-8');
            echo '<div class="alert alert-' . $type . ' alert-dismissible alert-auto-dismiss fade show" role="alert">'
               . $msg
               . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        ?>
