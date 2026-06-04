<?php
/**
 * List all issue/return transactions.
 *
 * For books still on loan, an estimated fine is shown live based on how many
 * days past the due date we currently are (FINE_PER_DAY each).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$rows = $conn->query(
    "SELECT ib.*, b.title, s.name AS student_name, s.roll_no
     FROM issued_books ib
     JOIN books b    ON b.id = ib.book_id
     JOIN students s ON s.id = ib.student_id
     ORDER BY ib.id DESC"
);

$today = new DateTime('today');

$pageTitle = 'Issued / Return';
include __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-arrow-repeat"></i> All Issued Books</div>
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
                        <th>Fine</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($rows && $rows->num_rows > 0): ?>
                    <?php while ($r = $rows->fetch_assoc()): ?>
                        <?php
                        // For active loans, compute a live (estimated) fine.
                        $displayFine = (float) $r['fine'];
                        if ($r['status'] === 'issued') {
                            $due = new DateTime($r['due_date']);
                            if ($today > $due) {
                                $lateDays    = (int) $today->diff($due)->days;
                                $displayFine = $lateDays * FINE_PER_DAY;
                            }
                        }
                        ?>
                        <tr>
                            <td><?php echo (int) $r['id']; ?></td>
                            <td><?php echo e($r['title']); ?></td>
                            <td><?php echo e($r['student_name']); ?> <span class="text-muted small">(<?php echo e($r['roll_no']); ?>)</span></td>
                            <td><?php echo e($r['issue_date']); ?></td>
                            <td><?php echo e($r['due_date']); ?></td>
                            <td><?php echo $r['return_date'] ? e($r['return_date']) : '<span class="text-muted">—</span>'; ?></td>
                            <td>
                                <?php if ($displayFine > 0): ?>
                                    <span class="badge bg-danger">Rs <?php echo number_format($displayFine, 2); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Rs 0.00</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r['status'] === 'issued'): ?>
                                    <span class="badge bg-warning text-dark">Issued</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Returned</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ($r['status'] === 'issued'): ?>
                                    <a href="return_book.php?id=<?php echo (int) $r['id']; ?>"
                                       class="btn btn-sm btn-success"
                                       onclick="return confirm('Mark this book as returned?');">
                                        <i class="bi bi-box-arrow-in-left"></i> Return
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Completed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No issued books yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
