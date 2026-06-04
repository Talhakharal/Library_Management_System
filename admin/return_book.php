<?php
/**
 * Return Book
 * Handles book returns with automatic fine calculation
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Return Book";

// Handle return action
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return_id'])) {
    $return_id = intval($_POST['return_id']);
    $return_date = date('Y-m-d');

    // Get the issued book details
    $stmt = $conn->prepare("SELECT * FROM issued_books WHERE id = ? AND status = 'issued'");
    $stmt->bind_param("i", $return_id);
    $stmt->execute();
    $issued = $stmt->get_result()->fetch_assoc();

    if ($issued) {
        // Calculate fine
        $fine = calculate_fine($issued['due_date'], $return_date);

        // Update issued_books record
        $update = $conn->prepare("UPDATE issued_books SET return_date = ?, fine_amount = ?, status = 'returned' WHERE id = ?");
        $update->bind_param("sdi", $return_date, $fine, $return_id);

        if ($update->execute()) {
            // Increase available count
            $conn->query("UPDATE books SET available = available + 1 WHERE id = " . $issued['book_id']);

            if ($fine > 0) {
                $_SESSION['success_message'] = "Book returned successfully! Fine amount: Rs. " . number_format($fine, 2);
            } else {
                $_SESSION['success_message'] = "Book returned successfully! No fine applicable.";
            }
        } else {
            $_SESSION['error_message'] = "Error processing return.";
        }
    } else {
        $_SESSION['error_message'] = "Invalid record.";
    }
    header("Location: return_book.php");
    exit();
}

// Get currently issued books (pending return)
$sql = "SELECT ib.*, b.title, b.author, s.name as student_name, s.roll_no
        FROM issued_books ib
        JOIN books b ON ib.book_id = b.id
        JOIN students s ON ib.student_id = s.id
        WHERE ib.status = 'issued'
        ORDER BY ib.due_date ASC";
$issued_books = $conn->query($sql);

// Get recently returned books
$sql_returned = "SELECT ib.*, b.title, s.name as student_name
                 FROM issued_books ib
                 JOIN books b ON ib.book_id = b.id
                 JOIN students s ON ib.student_id = s.id
                 WHERE ib.status = 'returned'
                 ORDER BY ib.return_date DESC
                 LIMIT 10";
$returned_books = $conn->query($sql_returned);

require_once '../includes/header.php';
?>

<!-- Books Pending Return -->
<div class="card fade-in mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-box-arrow-in-left"></i> Books Pending Return</h5>
    </div>
    <div class="card-body">
        <?php if ($issued_books->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Student</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Fine (if returned today)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $issued_books->fetch_assoc()):
                            $fine = calculate_fine($row['due_date']);
                        ?>
                        <tr class="<?php echo ($fine > 0) ? 'overdue-row' : ''; ?>">
                            <td>
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($row['author']); ?></small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($row['student_name']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($row['roll_no']); ?></small>
                            </td>
                            <td><?php echo format_date($row['issue_date']); ?></td>
                            <td><?php echo format_date($row['due_date']); ?></td>
                            <td>
                                <?php if ($fine > 0): ?>
                                    <span class="fine-badge">Rs. <?php echo number_format($fine, 2); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success">No Fine</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" action="return_book.php" style="display:inline;">
                                    <input type="hidden" name="return_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-sm"
                                            onclick="return confirm('Confirm return of this book?<?php echo ($fine > 0) ? ' Fine: Rs. ' . number_format($fine, 2) : ''; ?>')">
                                        <i class="bi bi-check-circle"></i> Return
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No books pending return.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Recently Returned Books -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recently Returned Books</h5>
    </div>
    <div class="card-body">
        <?php if ($returned_books->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Student</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Fine</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $returned_books->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                            <td><?php echo format_date($row['issue_date']); ?></td>
                            <td><?php echo format_date($row['due_date']); ?></td>
                            <td><?php echo format_date($row['return_date']); ?></td>
                            <td>
                                <?php if ($row['fine_amount'] > 0): ?>
                                    <span class="fine-badge">Rs. <?php echo number_format($row['fine_amount'], 2); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success">No Fine</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No returned books yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
