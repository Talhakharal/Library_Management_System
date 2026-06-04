<?php
/**
 * Issue a book to a student.
 *
 * Records the issue date and a calculated due date (issue date + LOAN_DAYS),
 * then decrements the book's available-copies count.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookId    = (int) ($_POST['book_id'] ?? 0);
    $studentId = (int) ($_POST['student_id'] ?? 0);
    $issueDate = $_POST['issue_date'] ?? date('Y-m-d');

    // Validate the issue date; fall back to today if malformed.
    $ts = strtotime($issueDate);
    $issueDate = $ts ? date('Y-m-d', $ts) : date('Y-m-d');
    $dueDate   = date('Y-m-d', strtotime($issueDate . ' +' . LOAN_DAYS . ' days'));

    if ($bookId <= 0 || $studentId <= 0) {
        set_flash('danger', 'Please select both a book and a student.');
        header('Location: issue_book.php');
        exit;
    }

    // Check availability before issuing.
    $stmt = $conn->prepare('SELECT available_copies FROM books WHERE id = ?');
    $stmt->bind_param('i', $bookId);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$book || (int) $book['available_copies'] < 1) {
        set_flash('danger', 'This book is not available right now.');
        header('Location: issue_book.php');
        exit;
    }

    // Insert the transaction and decrement availability atomically.
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare(
            "INSERT INTO issued_books (book_id, student_id, issue_date, due_date, status)
             VALUES (?, ?, ?, ?, 'issued')"
        );
        $stmt->bind_param('iiss', $bookId, $studentId, $issueDate, $dueDate);
        $stmt->execute();
        $stmt->close();

        $conn->query('UPDATE books SET available_copies = available_copies - 1 WHERE id = ' . $bookId);
        $conn->commit();
        set_flash('success', 'Book issued successfully. Due date: ' . $dueDate);
    } catch (Throwable $ex) {
        $conn->rollback();
        set_flash('danger', 'Failed to issue book. Please try again.');
    }
    header('Location: issued_books.php');
    exit;
}

// Books that still have copies available.
$books    = $conn->query('SELECT id, title, available_copies FROM books WHERE available_copies > 0 ORDER BY title');
$students = $conn->query('SELECT id, roll_no, name FROM students ORDER BY name');

$pageTitle = 'Issue Book';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-arrow-up-right-circle"></i> Issue a Book</div>
            <div class="card-body">
                <form method="post" action="issue_book.php">
                    <div class="mb-3">
                        <label class="form-label">Book</label>
                        <select name="book_id" class="form-select" required>
                            <option value="">-- Select a book --</option>
                            <?php while ($b = $books->fetch_assoc()): ?>
                                <option value="<?php echo (int) $b['id']; ?>">
                                    <?php echo e($b['title']); ?> (<?php echo (int) $b['available_copies']; ?> available)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select name="student_id" class="form-select" required>
                            <option value="">-- Select a student --</option>
                            <?php while ($s = $students->fetch_assoc()): ?>
                                <option value="<?php echo (int) $s['id']; ?>">
                                    <?php echo e($s['name']); ?> (<?php echo e($s['roll_no']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Issue Date</label>
                        <input type="date" name="issue_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        <div class="form-text">Due date is automatically set to <?php echo LOAN_DAYS; ?> days after the issue date.</div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Issue Book</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
