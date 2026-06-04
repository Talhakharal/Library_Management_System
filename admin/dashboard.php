<?php
/**
 * Admin dashboard.
 *
 * Shows summary statistics: total books, total students, issued books
 * and returned books, plus a list of the most recent transactions.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

/** Tiny helper to run a COUNT query and return the integer result. */
function countRows(mysqli $conn, string $sql): int
{
    $res = $conn->query($sql);
    $row = $res ? $res->fetch_row() : [0];
    return (int) ($row[0] ?? 0);
}

$totalBooks    = countRows($conn, 'SELECT COUNT(*) FROM books');
$totalStudents = countRows($conn, 'SELECT COUNT(*) FROM students');
$issuedBooks   = countRows($conn, "SELECT COUNT(*) FROM issued_books WHERE status = 'issued'");
$returnedBooks = countRows($conn, "SELECT COUNT(*) FROM issued_books WHERE status = 'returned'");

// Recent transactions (latest 5) with joined book/student names.
$recent = $conn->query(
    "SELECT ib.id, b.title, s.name AS student, ib.issue_date, ib.due_date, ib.return_date, ib.status, ib.fine
     FROM issued_books ib
     JOIN books b    ON b.id = ib.book_id
     JOIN students s ON s.id = ib.student_id
     ORDER BY ib.id DESC
     LIMIT 5"
);

$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-grad-blue">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small">Total Books</div>
                    <div class="stat-number"><?php echo $totalBooks; ?></div>
                </div>
                <i class="bi bi-journals stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-grad-green">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small">Total Students</div>
                    <div class="stat-number"><?php echo $totalStudents; ?></div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-grad-orange">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small">Issued Books</div>
                    <div class="stat-number"><?php echo $issuedBooks; ?></div>
                </div>
                <i class="bi bi-arrow-up-right-circle stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card bg-grad-red">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-uppercase small">Returned Books</div>
                    <div class="stat-number"><?php echo $returnedBooks; ?></div>
                </div>
                <i class="bi bi-arrow-down-left-circle stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white fw-semibold">
        <i class="bi bi-clock-history"></i> Recent Transactions
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book</th>
                        <th>Student</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Fine</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($recent && $recent->num_rows > 0): ?>
                    <?php while ($row = $recent->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int) $row['id']; ?></td>
                            <td><?php echo e($row['title']); ?></td>
                            <td><?php echo e($row['student']); ?></td>
                            <td><?php echo e($row['issue_date']); ?></td>
                            <td><?php echo e($row['due_date']); ?></td>
                            <td><?php echo $row['return_date'] ? e($row['return_date']) : '<span class="text-muted">—</span>'; ?></td>
                            <td>
                                <?php if ($row['status'] === 'issued'): ?>
                                    <span class="badge bg-warning text-dark">Issued</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Returned</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo number_format((float) $row['fine'], 2); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No transactions yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
