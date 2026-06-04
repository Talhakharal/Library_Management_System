<?php
/**
 * Issue Book to Student
 * Allows admin to issue available books to registered students
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Issue Book";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = intval($_POST['book_id']);
    $student_id = intval($_POST['student_id']);
    $issue_date = clean_input($_POST['issue_date']);
    $due_date = clean_input($_POST['due_date']);

    if ($book_id == 0 || $student_id == 0 || empty($issue_date) || empty($due_date)) {
        $_SESSION['error_message'] = "Please fill all fields.";
    } else {
        // Check book availability
        $book_check = $conn->prepare("SELECT available FROM books WHERE id = ?");
        $book_check->bind_param("i", $book_id);
        $book_check->execute();
        $book_result = $book_check->get_result()->fetch_assoc();

        if (!$book_result || $book_result['available'] <= 0) {
            $_SESSION['error_message'] = "This book is not available for issuing.";
        } else {
            // Check if student already has this book issued
            $dup_check = $conn->prepare("SELECT id FROM issued_books WHERE book_id = ? AND student_id = ? AND status = 'issued'");
            $dup_check->bind_param("ii", $book_id, $student_id);
            $dup_check->execute();
            if ($dup_check->get_result()->num_rows > 0) {
                $_SESSION['error_message'] = "This book is already issued to this student.";
            } else {
                // Issue the book
                $stmt = $conn->prepare("INSERT INTO issued_books (book_id, student_id, issue_date, due_date, status) VALUES (?, ?, ?, ?, 'issued')");
                $stmt->bind_param("iiss", $book_id, $student_id, $issue_date, $due_date);

                if ($stmt->execute()) {
                    // Decrease available count
                    $conn->query("UPDATE books SET available = available - 1 WHERE id = $book_id");
                    $_SESSION['success_message'] = "Book issued successfully!";
                    header("Location: issue_book.php");
                    exit();
                } else {
                    $_SESSION['error_message'] = "Error issuing book.";
                }
            }
        }
    }
}

// Get available books
$books = $conn->query("SELECT * FROM books WHERE available > 0 ORDER BY title");
// Get students
$students = $conn->query("SELECT * FROM students ORDER BY name");

require_once '../includes/header.php';
?>

<div class="row justify-content-center fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-box-arrow-right"></i> Issue Book to Student</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="issue_book.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="book_id" class="form-label">Select Book *</label>
                        <select class="form-select" id="book_id" name="book_id" required>
                            <option value="">-- Select a Book --</option>
                            <?php while ($book = $books->fetch_assoc()): ?>
                                <option value="<?php echo $book['id']; ?>">
                                    <?php echo htmlspecialchars($book['title']); ?> 
                                    by <?php echo htmlspecialchars($book['author']); ?>
                                    (Available: <?php echo $book['available']; ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Select Student *</label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">-- Select a Student --</option>
                            <?php while ($student = $students->fetch_assoc()): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo htmlspecialchars($student['name']); ?>
                                    (<?php echo htmlspecialchars($student['roll_no']); ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="issue_date" class="form-label">Issue Date *</label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date"
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control" id="due_date" name="due_date"
                                   value="<?php echo date('Y-m-d', strtotime('+' . LOAN_PERIOD_DAYS . ' days')); ?>" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Issue Book
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Currently Issued Books -->
<div class="card mt-4 fade-in">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-check"></i> Currently Issued Books</h5>
    </div>
    <div class="card-body">
        <?php
        $issued = $conn->query("SELECT ib.*, b.title, s.name as student_name, s.roll_no 
                                FROM issued_books ib
                                JOIN books b ON ib.book_id = b.id
                                JOIN students s ON ib.student_id = s.id
                                WHERE ib.status = 'issued'
                                ORDER BY ib.issue_date DESC");
        ?>
        <?php if ($issued->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Student</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $issued->fetch_assoc()): ?>
                        <tr class="<?php echo (strtotime($row['due_date']) < time()) ? 'overdue-row' : ''; ?>">
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['student_name']); ?> (<?php echo htmlspecialchars($row['roll_no']); ?>)</td>
                            <td><?php echo format_date($row['issue_date']); ?></td>
                            <td><?php echo format_date($row['due_date']); ?></td>
                            <td>
                                <?php if (strtotime($row['due_date']) < time()): ?>
                                    <span class="badge bg-danger">Overdue</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Issued</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No books currently issued.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
