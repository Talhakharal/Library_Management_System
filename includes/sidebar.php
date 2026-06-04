<?php
/**
 * Sidebar navigation for the admin panel.
 *
 * Highlights the active link based on the current script name.
 */
$current = basename($_SERVER['PHP_SELF']);

/** Helper that returns "active" when $page matches the current page. */
function navActive($page, $current)
{
    return $page === $current ? 'active' : '';
}
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-book-half"></i>
        <span>Library<strong>MS</strong></span>
    </div>
    <ul class="sidebar-nav list-unstyled">
        <li>
            <a href="dashboard.php" class="<?php echo navActive('dashboard.php', $current); ?>">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="books.php" class="<?php echo navActive('books.php', $current); ?> <?php echo navActive('edit_book.php', $current); ?>">
                <i class="bi bi-journals"></i> <span>Books</span>
            </a>
        </li>
        <li>
            <a href="students.php" class="<?php echo navActive('students.php', $current); ?> <?php echo navActive('edit_student.php', $current); ?>">
                <i class="bi bi-people"></i> <span>Students</span>
            </a>
        </li>
        <li>
            <a href="issue_book.php" class="<?php echo navActive('issue_book.php', $current); ?>">
                <i class="bi bi-arrow-up-right-circle"></i> <span>Issue Book</span>
            </a>
        </li>
        <li>
            <a href="issued_books.php" class="<?php echo navActive('issued_books.php', $current); ?>">
                <i class="bi bi-arrow-repeat"></i> <span>Issued / Return</span>
            </a>
        </li>
        <li class="mt-3">
            <a href="logout.php">
                <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>
