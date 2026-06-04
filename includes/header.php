<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Library Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

<!-- Sidebar Navigation -->
<div class="sidebar">
    <div class="brand">
        <h4><i class="bi bi-book-half"></i> LMS</h4>
        <small>Library Management</small>
    </div>
    <ul class="nav-menu">
        <li>
            <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="manage_books.php" class="<?php echo in_array(basename($_SERVER['PHP_SELF']), ['manage_books.php', 'add_book.php', 'edit_book.php']) ? 'active' : ''; ?>">
                <i class="bi bi-book"></i> Manage Books
            </a>
        </li>
        <li>
            <a href="students.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i> Students
            </a>
        </li>
        <div class="menu-divider"></div>
        <li>
            <a href="issue_book.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'issue_book.php' ? 'active' : ''; ?>">
                <i class="bi bi-box-arrow-right"></i> Issue Book
            </a>
        </li>
        <li>
            <a href="return_book.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'return_book.php' ? 'active' : ''; ?>">
                <i class="bi bi-box-arrow-in-left"></i> Return Book
            </a>
        </li>
        <div class="menu-divider"></div>
        <li>
            <a href="../logout.php">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </li>
    </ul>
</div>

<!-- Main Content Area -->
<div class="main-content">

<!-- Top Navbar -->
<div class="top-navbar">
    <div>
        <button class="btn btn-light d-md-none me-2" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <h4 class="d-inline"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h4>
    </div>
    <div class="d-flex align-items-center">
        <span class="text-muted me-3">
            <i class="bi bi-person-circle"></i> 
            <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
        </span>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</div>

<!-- Alert Messages -->
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle"></i> <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle"></i> <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
