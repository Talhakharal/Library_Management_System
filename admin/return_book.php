<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Return Book";

// Handle return form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'return_book') {
    $issue_id = clean_input($_POST['issue_id']);
    $return_date = clean_input($_POST['return_date']);
    
    // Validate input
    $errors = [];
    
    if (empty($issue_id) || !is_numeric($issue_id)) {
        $errors[] = "Invalid issue record.";
    }
    
    if (empty($return_date)) {
        $errors[] = "Return date is required.";
    }
    
    // Check if issue record exists and is issued
    $check_sql = "SELECT ib.*, b.title, s.name as student_name 
                  FROM issued_books ib 
                  JOIN books b ON ib.book_id = b.id 
                  JOIN students s ON ib.student_id = s.id 
                  WHERE ib.id = ? AND ib.status = 'issued'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $issue_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows === 0) {
        $errors[] = "Invalid or already returned book.";
    }
    
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            $issue_data = $check_result->fetch_assoc();
            
            // Update issued_books record
            $update_sql = "UPDATE issued_books SET status = 'returned', return_date = ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $return_date, $issue_id);
            $update_stmt->execute();
            
            // Update book available count
            $book_sql = "UPDATE books SET available = available + 1 WHERE id = ?";
            $book_stmt = $conn->prepare($book_sql);
            $book_stmt->bind_param("i", $issue_data['book_id']);
            $book_stmt->execute();
            
            // Commit transaction
            $conn->commit();
            
            $_SESSION['success_message'] = "Book '" . htmlspecialchars($issue_data['title']) . "' returned successfully by " . htmlspecialchars($issue_data['student_name']) . "!";
            header("Location: return_book.php");
            exit();
        } catch (Exception $e) {
            // Rollback transaction
            $conn->rollback();
            $_SESSION['error_message'] = "Error returning book: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
}

// Get currently issued books
$sql = "SELECT ib.*, b.title, b.author, b.isbn, s.name as student_name, s.roll_no 
        FROM issued_books ib 
        JOIN books b ON ib.book_id = b.id 
        JOIN students s ON ib.student_id = s.id 
        WHERE ib.status = 'issued' 
        ORDER BY ib.issue_date ASC";
$result = $conn->query($sql);

// Get pre-selected issue ID from URL
$selected_issue_id = isset($_GET['issue_id']) ? (int)$_GET['issue_id'] : '';

// Get statistics
$total_issued_sql = "SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued'";
$total_issued_result = $conn->query($total_issued_sql);
$total_issued = $total_issued_result->fetch_assoc()['count'];

$overdue_sql = "SELECT COUNT(*) as count FROM issued_books 
                WHERE status = 'issued' AND issue_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$overdue_result = $conn->query($overdue_sql);
$overdue_count = $overdue_result->fetch_assoc()['count'];

$due_today_sql = "SELECT COUNT(*) as count FROM issued_books 
                  WHERE status = 'issued' AND issue_date = DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$due_today_result = $conn->query($due_today_sql);
$due_today_count = $due_today_result->fetch_assoc()['count'];
?>

<?php require_once '../includes/header.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-box-arrow-in-left"></i> Return Issued Book
                </h5>
            </div>
            <div class="card-body">
                <?php if ($result->num_rows > 0): ?>
                    <form method="POST" action="return_book.php" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="return_book">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="issue_id" class="form-label">Select Issued Book *</label>
                                <select class="form-select" id="issue_id" name="issue_id" required>
                                    <option value="">Choose an issued book...</option>
                                    <?php 
                                    $result->data_seek(0);
                                    while ($row = $result->fetch_assoc()): 
                                        $issue_date = new DateTime($row['issue_date']);
                                        $today = new DateTime();
                                        $interval = $issue_date->diff($today);
                                        $days_elapsed = $interval->days;
                                    ?>
                                        <option value="<?php echo $row['id']; ?>" 
                                                <?php echo ($selected_issue_id == $row['id']) ? 'selected' : ''; ?>
                                                data-days="<?php echo $days_elapsed; ?>">
                                            <?php echo htmlspecialchars($row['title']); ?> - 
                                            <?php echo htmlspecialchars($row['student_name']); ?>
                                            (<?php echo $days_elapsed; ?> days)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                                <div class="invalid-feedback">Please select a book to return.</div>
                                <div id="book-info" class="form-text mt-2"></div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="return_date" class="form-label">Return Date *</label>
                                <input type="date" class="form-control" id="return_date" name="return_date" 
                                       required value="<?php echo date('Y-m-d'); ?>">
                                <div class="invalid-feedback">Please select return date.</div>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-box-arrow-in-left"></i> Return Book
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle" style="font-size: 4rem; color: #28a745;"></i>
                        <h4 class="mt-3 text-muted">All Books Returned</h4>
                        <p class="text-muted">There are no books currently issued to students.</p>
                        <a href="issue_book.php" class="btn btn-primary">
                            <i class="bi bi-box-arrow-right"></i> Issue a Book
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Currently Issued Books Table -->
        <?php if ($result->num_rows > 0): ?>
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-list-check"></i> All Currently Issued Books
                </h6>
                <button class="btn btn-sm btn-outline-primary btn-print">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Book Details</th>
                                <th>Student</th>
                                <th>Issue Date</th>
                                <th>Days Elapsed</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $result->data_seek(0);
                            while ($row = $result->fetch_assoc()): 
                                $issue_date = new DateTime($row['issue_date']);
                                $today = new DateTime();
                                $interval = $issue_date->diff($today);
                                $days_elapsed = $interval->days;
                            ?>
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
                                        <?php 
                                        if ($days_elapsed > 30) {
                                            echo '<span class="badge bg-danger">' . $days_elapsed . ' days</span>';
                                        } elseif ($days_elapsed > 14) {
                                            echo '<span class="badge bg-warning">' . $days_elapsed . ' days</span>';
                                        } else {
                                            echo '<span class="badge bg-success">' . $days_elapsed . ' days</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if ($days_elapsed > 30) {
                                            echo '<span class="badge bg-danger">Overdue</span>';
                                        } elseif ($days_elapsed > 14) {
                                            echo '<span class="badge bg-warning">Due Soon</span>';
                                        } else {
                                            echo '<span class="badge bg-success">Normal</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="return_book.php" class="d-inline">
                                            <input type="hidden" name="action" value="return_book">
                                            <input type="hidden" name="issue_id" value="<?php echo $row['id']; ?>">
                                            <input type="hidden" name="return_date" value="<?php echo date('Y-m-d'); ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-box-arrow-in-left"></i> Return
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <!-- Statistics Card -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up"></i> Return Statistics
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-12 mb-3">
                        <h4 class="text-primary"><?php echo $total_issued; ?></h4>
                        <small class="text-muted">Books Currently Issued</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-danger"><?php echo $overdue_count; ?></h5>
                        <small class="text-muted">Overdue Books</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-warning"><?php echo $due_today_count; ?></h5>
                        <small class="text-muted">Due Today</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Overdue Books Alert -->
        <?php 
        $overdue_sql = "SELECT ib.*, b.title, s.name as student_name 
                       FROM issued_books ib 
                       JOIN books b ON ib.book_id = b.id 
                       JOIN students s ON ib.student_id = s.id 
                       WHERE ib.status = 'issued' AND ib.issue_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                       ORDER BY ib.issue_date ASC 
                       LIMIT 5";
        $overdue_result = $conn->query($overdue_sql);
        
        if ($overdue_result->num_rows > 0):
        ?>
        <div class="card mt-4 border-danger">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">
                    <i class="bi bi-exclamation-triangle"></i> Overdue Books
                </h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <?php while ($row = $overdue_result->fetch_assoc()): 
                        $issue_date = new DateTime($row['issue_date']);
                        $today = new DateTime();
                        $interval = $issue_date->diff($today);
                        $days_elapsed = $interval->days;
                    ?>
                        <div class="list-group-item">
                            <h6 class="mb-1"><?php echo htmlspecialchars($row['title']); ?></h6>
                            <p class="mb-1 small text-muted">
                                <i class="bi bi-person"></i> <?php echo htmlspecialchars($row['student_name']); ?>
                            </p>
                            <small class="text-danger">
                                <i class="bi bi-clock"></i> <?php echo $days_elapsed - 30; ?> days overdue
                            </small>
                            <div class="mt-2">
                                <form method="POST" action="return_book.php" class="d-inline">
                                    <input type="hidden" name="action" value="return_book">
                                    <input type="hidden" name="issue_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="return_date" value="<?php echo date('Y-m-d'); ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-box-arrow-in-left"></i> Return Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php if ($overdue_count > 5): ?>
                    <div class="text-center mt-3">
                        <small class="text-muted">Showing 5 of <?php echo $overdue_count; ?> overdue books</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Return Guidelines -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle"></i> Return Guidelines
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0 small">
                    <li>Books should be returned within 30 days of issue.</li>
                    <li>Overdue books are highlighted in red.</li>
                    <li>Book availability is automatically updated upon return.</li>
                    <li>Return date defaults to today's date.</li>
                    <li>Students can be charged for overdue books (feature can be added).</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
