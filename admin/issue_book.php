<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Issue Book";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = clean_input($_POST['book_id']);
    $student_id = clean_input($_POST['student_id']);
    $issue_date = clean_input($_POST['issue_date']);
    
    // Validate input
    $errors = [];
    
    if (empty($book_id) || !is_numeric($book_id)) {
        $errors[] = "Please select a valid book.";
    }
    
    if (empty($student_id) || !is_numeric($student_id)) {
        $errors[] = "Please select a valid student.";
    }
    
    if (empty($issue_date)) {
        $errors[] = "Issue date is required.";
    }
    
    // Check if book is available
    $book_sql = "SELECT available FROM books WHERE id = ?";
    $book_stmt = $conn->prepare($book_sql);
    $book_stmt->bind_param("i", $book_id);
    $book_stmt->execute();
    $book_result = $book_stmt->get_result();
    
    if ($book_result->num_rows === 0) {
        $errors[] = "Selected book not found.";
    } else {
        $book_data = $book_result->fetch_assoc();
        if ($book_data['available'] <= 0) {
            $errors[] = "This book is not available for issuing.";
        }
    }
    
    // Check if student exists
    $student_sql = "SELECT id FROM students WHERE id = ?";
    $student_stmt = $conn->prepare($student_sql);
    $student_stmt->bind_param("i", $student_id);
    $student_stmt->execute();
    $student_result = $student_stmt->get_result();
    
    if ($student_result->num_rows === 0) {
        $errors[] = "Selected student not found.";
    }
    
    // Check if student already has this book issued
    $check_sql = "SELECT id FROM issued_books WHERE book_id = ? AND student_id = ? AND status = 'issued'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $book_id, $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "This student already has this book issued.";
    }
    
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert issue record
            $issue_sql = "INSERT INTO issued_books (book_id, student_id, issue_date, status) VALUES (?, ?, ?, 'issued')";
            $issue_stmt = $conn->prepare($issue_sql);
            $issue_stmt->bind_param("iis", $book_id, $student_id, $issue_date);
            $issue_stmt->execute();
            
            // Update book available count
            $update_sql = "UPDATE books SET available = available - 1 WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("i", $book_id);
            $update_stmt->execute();
            
            // Commit transaction
            $conn->commit();
            
            $_SESSION['success_message'] = "Book issued successfully!";
            header("Location: issue_book.php");
            exit();
        } catch (Exception $e) {
            // Rollback transaction
            $conn->rollback();
            $_SESSION['error_message'] = "Error issuing book: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
}

// Get available books
$books_sql = "SELECT * FROM books WHERE available > 0 ORDER BY title ASC";
$books_result = $conn->query($books_sql);

// Get all students
$students_sql = "SELECT * FROM students ORDER BY name ASC";
$students_result = $conn->query($students_sql);

// Get pre-selected values from URL
$selected_book_id = isset($_GET['book_id']) ? (int)$_GET['book_id'] : '';
$selected_student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : '';

// Get recent issued books
$recent_sql = "SELECT ib.*, b.title, b.author, s.name as student_name, s.roll_no 
               FROM issued_books ib 
               JOIN books b ON ib.book_id = b.id 
               JOIN students s ON ib.student_id = s.id 
               WHERE ib.status = 'issued' 
               ORDER BY ib.issue_date DESC 
               LIMIT 5";
$recent_result = $conn->query($recent_sql);
?>

<?php require_once '../includes/header.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-box-arrow-right"></i> Issue Book to Student
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="issue_book.php" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="book_id" class="form-label">Select Book *</label>
                            <select class="form-select" id="book_id" name="book_id" required>
                                <option value="">Choose a book...</option>
                                <?php while ($book = $books_result->fetch_assoc()): ?>
                                    <option value="<?php echo $book['id']; ?>" 
                                            data-available="<?php echo $book['available']; ?>"
                                            data-quantity="<?php echo $book['quantity']; ?>"
                                            <?php echo ($selected_book_id == $book['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($book['title']); ?> 
                                        (<?php echo htmlspecialchars($book['author']); ?>)
                                        - Available: <?php echo $book['available']; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="invalid-feedback">Please select a book.</div>
                            <div id="availability-info" class="form-text mt-2"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">Select Student *</label>
                            <select class="form-select" id="student_id" name="student_id" required>
                                <option value="">Choose a student...</option>
                                <?php while ($student = $students_result->fetch_assoc()): ?>
                                    <option value="<?php echo $student['id']; ?>" 
                                            <?php echo ($selected_student_id == $student['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($student['name']); ?> 
                                        (<?php echo htmlspecialchars($student['roll_no']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                            <div class="invalid-feedback">Please select a student.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="issue_date" class="form-label">Issue Date *</label>
                            <input type="date" class="form-control" id="issue_date" name="issue_date" 
                                   required value="<?php echo date('Y-m-d'); ?>">
                            <div class="invalid-feedback">Please select issue date.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quick Actions</label>
                            <div class="btn-group w-100" role="group">
                                <a href="manage_books.php" class="btn btn-outline-primary">
                                    <i class="bi bi-book"></i> Manage Books
                                </a>
                                <a href="students.php" class="btn btn-outline-success">
                                    <i class="bi bi-people"></i> Manage Students
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-right"></i> Issue Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Book Information Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle"></i> Issue Guidelines
                </h6>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Only books with available copies can be issued.</li>
                    <li>Each student can borrow the same book only once.</li>
                    <li>Issue date defaults to today's date.</li>
                    <li>Book availability is automatically updated.</li>
                    <li>Use the return book feature when books are returned.</li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Currently Issued Books -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-clock-history"></i> Currently Issued Books
                </h6>
            </div>
            <div class="card-body">
                <?php if ($recent_result->num_rows > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($row = $recent_result->fetch_assoc()): 
                            $issue_date = new DateTime($row['issue_date']);
                            $today = new DateTime();
                            $interval = $issue_date->diff($today);
                            $days_elapsed = $interval->days;
                        ?>
                            <div class="list-group-item">
                                <h6 class="mb-1"><?php echo htmlspecialchars($row['title']); ?></h6>
                                <p class="mb-1 small text-muted">
                                    <i class="bi bi-person"></i> <?php echo htmlspecialchars($row['student_name']); ?><br>
                                    <i class="bi bi-card-text"></i> <?php echo htmlspecialchars($row['roll_no']); ?>
                                </p>
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> Issued: <?php echo format_date($row['issue_date']); ?><br>
                                    <i class="bi bi-clock"></i> <?php echo $days_elapsed; ?> days ago
                                </small>
                                <div class="mt-2">
                                    <a href="return_book.php?issue_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-box-arrow-in-left"></i> Return
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="return_book.php" class="btn btn-sm btn-outline-primary">
                            View All Issued Books
                        </a>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="bi bi-inbox" style="font-size: 2rem; color: #6c757d;"></i>
                        <p class="text-muted mt-2 mb-0">No books currently issued.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up"></i> Quick Statistics
                </h6>
            </div>
            <div class="card-body">
                <?php 
                $total_books_sql = "SELECT COUNT(*) as count FROM books WHERE available > 0";
                $total_books_result = $conn->query($total_books_sql);
                $available_books = $total_books_result->fetch_assoc()['count'];
                
                $total_students_sql = "SELECT COUNT(*) as count FROM students";
                $total_students_result = $conn->query($total_students_sql);
                $total_students = $total_students_result->fetch_assoc()['count'];
                
                $issued_today_sql = "SELECT COUNT(*) as count FROM issued_books WHERE issue_date = CURDATE()";
                $issued_today_result = $conn->query($issued_today_sql);
                $issued_today = $issued_today_result->fetch_assoc()['count'];
                ?>
                
                <div class="row text-center">
                    <div class="col-4">
                        <h5 class="text-primary"><?php echo $available_books; ?></h5>
                        <small class="text-muted">Available Books</small>
                    </div>
                    <div class="col-4">
                        <h5 class="text-success"><?php echo $total_students; ?></h5>
                        <small class="text-muted">Students</small>
                    </div>
                    <div class="col-4">
                        <h5 class="text-warning"><?php echo $issued_today; ?></h5>
                        <small class="text-muted">Issued Today</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
