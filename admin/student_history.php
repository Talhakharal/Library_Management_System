<?php
require_once '../includes/db.php';
check_admin_login();

// Get student ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid student ID.";
    header("Location: students.php");
    exit();
}

$student_id = $_GET['id'];

// Get student details
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error_message'] = "Student not found.";
    header("Location: students.php");
    exit();
}

$student = $result->fetch_assoc();
$page_title = "Student History - " . $student['name'];

// Get student's book issue history
$sql = "SELECT ib.*, b.title, b.author, b.isbn 
        FROM issued_books ib 
        JOIN books b ON ib.book_id = b.id 
        WHERE ib.student_id = ? 
        ORDER BY ib.issue_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$history_result = $stmt->get_result();

// Get statistics
$total_issued_sql = "SELECT COUNT(*) as total FROM issued_books WHERE student_id = ?";
$total_stmt = $conn->prepare($total_issued_sql);
$total_stmt->bind_param("i", $student_id);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_books = $total_result->fetch_assoc()['total'];

$currently_issued_sql = "SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'issued'";
$current_stmt = $conn->prepare($currently_issued_sql);
$current_stmt->bind_param("i", $student_id);
$current_stmt->execute();
$current_result = $current_stmt->get_result();
$currently_issued = $current_result->fetch_assoc()['count'];

$returned_sql = "SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'returned'";
$returned_stmt = $conn->prepare($returned_sql);
$returned_stmt->bind_param("i", $student_id);
$returned_stmt->execute();
$returned_result = $returned_stmt->get_result();
$returned_books = $returned_result->fetch_assoc()['count'];
?>

<?php require_once '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Student History</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="students.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Students
            </a>
            <a href="issue_book.php?student_id=<?php echo $student_id; ?>" class="btn btn-primary">
                <i class="bi bi-box-arrow-right"></i> Issue Book
            </a>
        </div>
    </div>
</div>

<!-- Student Information Card -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-person-circle"></i> Student Information
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Roll Number:</strong></td>
                        <td><span class="badge bg-info"><?php echo htmlspecialchars($student['roll_no']); ?></span></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td><?php echo htmlspecialchars($student['phone']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Currently Issued:</strong></td>
                        <td><span class="badge bg-warning"><?php echo $currently_issued; ?> Books</span></td>
                    </tr>
                    <tr>
                        <td><strong>Total Books Borrowed:</strong></td>
                        <td><span class="badge bg-primary"><?php echo $total_books; ?></span></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary"><?php echo $total_books; ?></h5>
                <p class="card-text">Total Books Borrowed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning"><?php echo $currently_issued; ?></h5>
                <p class="card-text">Currently Issued</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success"><?php echo $returned_books; ?></h5>
                <p class="card-text">Books Returned</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-info"><?php echo round(($returned_books / max($total_books, 1)) * 100, 1); ?>%</h5>
                <p class="card-text">Return Rate</p>
            </div>
        </div>
    </div>
</div>

<!-- Book History -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-clock-history"></i> Book Issue History
            <span class="badge bg-primary ms-2"><?php echo $history_result->num_rows; ?> Records</span>
        </h5>
        <div>
            <button class="btn btn-sm btn-outline-primary btn-print">
                <i class="bi bi-printer"></i> Print
            </button>
            <button class="btn btn-sm btn-outline-success btn-export">
                <i class="bi bi-download"></i> Export
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php if ($history_result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book Details</th>
                            <th>Issue Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $history_result->fetch_assoc()): 
                            // Calculate duration
                            $issue_date = new DateTime($row['issue_date']);
                            if ($row['return_date'] && $row['return_date'] != '0000-00-00') {
                                $return_date = new DateTime($row['return_date']);
                                $interval = $issue_date->diff($return_date);
                                $duration = $interval->days . ' days';
                            } else {
                                $today = new DateTime();
                                $interval = $issue_date->diff($today);
                                $duration = $interval->days . ' days (ongoing)';
                            }
                        ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['author']); ?></small><br>
                                    <small class="text-muted">ISBN: <?php echo htmlspecialchars($row['isbn']); ?></small>
                                </td>
                                <td><?php echo format_date($row['issue_date']); ?></td>
                                <td>
                                    <?php echo format_date($row['return_date']); ?>
                                    <?php if ($row['status'] == 'issued'): ?>
                                        <br><small class="text-warning">Not returned yet</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'issued'): ?>
                                        <span class="badge bg-warning">Issued</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($row['status'] == 'issued') {
                                        $days_elapsed = $interval->days;
                                        if ($days_elapsed > 30) {
                                            echo '<span class="text-danger">' . $duration . '</span>';
                                        } elseif ($days_elapsed > 14) {
                                            echo '<span class="text-warning">' . $duration . '</span>';
                                        } else {
                                            echo '<span class="text-success">' . $duration . '</span>';
                                        }
                                    } else {
                                        echo $duration;
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-clock-history" style="font-size: 4rem; color: #6c757d;"></i>
                <h4 class="mt-3 text-muted">No Book History</h4>
                <p class="text-muted">This student hasn't borrowed any books yet.</p>
                <a href="issue_book.php?student_id=<?php echo $student_id; ?>" class="btn btn-primary">
                    <i class="bi bi-box-arrow-right"></i> Issue First Book
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Currently Issued Books (if any) -->
<?php 
$currently_issued_sql = "SELECT ib.*, b.title, b.author, b.isbn 
                         FROM issued_books ib 
                         JOIN books b ON ib.book_id = b.id 
                         WHERE ib.student_id = ? AND ib.status = 'issued'";
$current_stmt = $conn->prepare($currently_issued_sql);
$current_stmt->bind_param("i", $student_id);
$current_stmt->execute();
$current_books_result = $current_stmt->get_result();

if ($current_books_result->num_rows > 0):
?>
<div class="card mt-4 border-warning">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">
            <i class="bi bi-exclamation-triangle"></i> Currently Issued Books
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Issue Date</th>
                        <th>Days Elapsed</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $current_books_result->fetch_assoc()): 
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
                                <a href="return_book.php?issue_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">
                                    <i class="bi bi-box-arrow-in-left"></i> Return Book
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
