<?php
/**
 * Admin Dashboard
 * Shows summary statistics and recent activity
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Dashboard";

// Get statistics
$total_books = get_total_books($conn);
$total_students = get_total_students($conn);
$issued_books = get_issued_books_count($conn);
$returned_books = get_returned_books_count($conn);

// Get recent issued books
$sql = "SELECT ib.*, b.title, b.author, s.name as student_name, s.roll_no
        FROM issued_books ib
        JOIN books b ON ib.book_id = b.id
        JOIN students s ON ib.student_id = s.id
        ORDER BY ib.issue_date DESC
        LIMIT 5";
$recent_issues = $conn->query($sql);

// Get overdue books
$sql_overdue = "SELECT ib.*, b.title, s.name as student_name
                FROM issued_books ib
                JOIN books b ON ib.book_id = b.id
                JOIN students s ON ib.student_id = s.id
                WHERE ib.status = 'issued' AND ib.due_date < CURDATE()
                ORDER BY ib.due_date ASC";
$overdue_books = $conn->query($sql_overdue);

require_once '../includes/header.php';
?>

<!-- Dashboard Statistics -->
<div class="row mb-4 fade-in">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card bg-books">
            <div class="stat-number"><?php echo $total_books; ?></div>
            <div class="stat-label">Total Books</div>
            <div class="stat-icon"><i class="bi bi-book"></i></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card bg-students">
            <div class="stat-number"><?php echo $total_students; ?></div>
            <div class="stat-label">Total Students</div>
            <div class="stat-icon"><i class="bi bi-people"></i></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card bg-issued">
            <div class="stat-number"><?php echo $issued_books; ?></div>
            <div class="stat-label">Issued Books</div>
            <div class="stat-icon"><i class="bi bi-box-arrow-right"></i></div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stat-card bg-returned">
            <div class="stat-number"><?php echo $returned_books; ?></div>
            <div class="stat-label">Returned Books</div>
            <div class="stat-icon"><i class="bi bi-box-arrow-in-left"></i></div>
        </div>
    </div>
</div>

<!-- Recent Activity & Overdue -->
<div class="row">
    <!-- Recent Issued Books -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Issued Books</h5>
                <a href="issue_book.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Issue New
                </a>
            </div>
            <div class="card-body">
                <?php if ($recent_issues->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recent_issues->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($row['author']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($row['student_name']); ?><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($row['roll_no']); ?></small>
                                    </td>
                                    <td><?php echo format_date($row['issue_date']); ?></td>
                                    <td>
                                        <?php if ($row['status'] == 'issued'): ?>
                                            <span class="badge bg-warning text-dark">Issued</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Returned</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No recent activity</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle text-danger"></i> Overdue Books</h5>
            </div>
            <div class="card-body">
                <?php if ($overdue_books->num_rows > 0): ?>
                    <?php while ($row = $overdue_books->fetch_assoc()): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
                            <div>
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($row['student_name']); ?></small>
                            </div>
                            <span class="fine-badge">
                                Rs. <?php echo calculate_fine($row['due_date']); ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-muted text-center">No overdue books</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
