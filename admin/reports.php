<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Library Reports";

// Get date range filter
$start_date = isset($_GET['start_date']) ? clean_input($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? clean_input($_GET['end_date']) : date('Y-m-d');

// Get overall statistics
$total_books = get_total_books($conn);
$total_students = get_total_students($conn);
$total_issued = get_issued_books_count($conn);
$total_returned = get_returned_books_count($conn);

// Get books by category
$category_sql = "SELECT category, COUNT(*) as count FROM books GROUP BY category ORDER BY count DESC";
$category_result = $conn->query($category_sql);

// Get popular books (most issued)
$popular_sql = "SELECT b.title, b.author, COUNT(ib.id) as issue_count 
                FROM books b 
                LEFT JOIN issued_books ib ON b.id = ib.book_id 
                GROUP BY b.id 
                HAVING issue_count > 0 
                ORDER BY issue_count DESC 
                LIMIT 10";
$popular_result = $conn->query($popular_sql);

// Get active students (most books borrowed)
$active_sql = "SELECT s.name, s.roll_no, COUNT(ib.id) as books_borrowed 
               FROM students s 
               LEFT JOIN issued_books ib ON s.id = ib.student_id 
               GROUP BY s.id 
               HAVING books_borrowed > 0 
               ORDER BY books_borrowed DESC 
               LIMIT 10";
$active_result = $conn->query($active_sql);

// Get monthly statistics
$monthly_sql = "SELECT DATE_FORMAT(issue_date, '%Y-%m') as month, 
                       COUNT(*) as issued_count,
                       SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as returned_count
                FROM issued_books 
                WHERE issue_date BETWEEN ? AND ? 
                GROUP BY DATE_FORMAT(issue_date, '%Y-%m') 
                ORDER BY month ASC";
$monthly_stmt = $conn->prepare($monthly_sql);
$monthly_stmt->bind_param("ss", $start_date, $end_date);
$monthly_stmt->execute();
$monthly_result = $monthly_stmt->get_result();

// Get overdue books
$overdue_sql = "SELECT ib.*, b.title, s.name as student_name 
                FROM issued_books ib 
                JOIN books b ON ib.book_id = b.id 
                JOIN students s ON ib.student_id = s.id 
                WHERE ib.status = 'issued' AND ib.issue_date < DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                ORDER BY ib.issue_date ASC";
$overdue_result = $conn->query($overdue_sql);

// Get books with low stock
$low_stock_sql = "SELECT * FROM books WHERE available <= 2 ORDER BY available ASC";
$low_stock_result = $conn->query($low_stock_sql);

// Get recent activity
$recent_sql = "SELECT ib.*, b.title, s.name as student_name, 
                      CASE WHEN ib.status = 'issued' THEN 'Book Issued' ELSE 'Book Returned' END as activity
               FROM issued_books ib 
               JOIN books b ON ib.book_id = b.id 
               JOIN students s ON ib.student_id = s.id 
               ORDER BY CASE WHEN ib.status = 'issued' THEN ib.issue_date ELSE ib.return_date END DESC 
               LIMIT 10";
$recent_result = $conn->query($recent_sql);
?>

<?php require_once '../includes/header.php'; ?>

<!-- Date Range Filter -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-calendar-range"></i> Filter Reports by Date Range
        </h5>
    </div>
    <div class="card-body">
        <form method="GET" action="reports.php" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" 
                       value="<?php echo $start_date; ?>">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" 
                       value="<?php echo $end_date; ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Apply Filter
                </button>
                <a href="reports.php" class="btn btn-outline-secondary ms-2">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Overview Statistics -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card text-center border-primary">
            <div class="card-body">
                <h2 class="text-primary"><?php echo $total_books; ?></h2>
                <p class="card-text">Total Books</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card text-center border-success">
            <div class="card-body">
                <h2 class="text-success"><?php echo $total_students; ?></h2>
                <p class="card-text">Total Students</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card text-center border-warning">
            <div class="card-body">
                <h2 class="text-warning"><?php echo $total_issued; ?></h2>
                <p class="card-text">Books Issued</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card text-center border-info">
            <div class="card-body">
                <h2 class="text-info"><?php echo $total_returned; ?></h2>
                <p class="card-text">Books Returned</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Books by Category -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-pie-chart"></i> Books by Category
                </h6>
                <button class="btn btn-sm btn-outline-primary btn-print">
                    <i class="bi bi-printer"></i>
                </button>
            </div>
            <div class="card-body">
                <?php if ($category_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Count</th>
                                    <th>Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total_category_books = 0;
                                $category_data = [];
                                while ($row = $category_result->fetch_assoc()) {
                                    $total_category_books += $row['count'];
                                    $category_data[] = $row;
                                }
                                
                                foreach ($category_data as $row):
                                    $percentage = round(($row['count'] / $total_category_books) * 100, 1);
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?php echo $row['count']; ?></span>
                                        </td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" 
                                                     style="width: <?php echo $percentage; ?>%;">
                                                    <?php echo $percentage; ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No category data available.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Popular Books -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-star"></i> Most Popular Books
                </h6>
                <button class="btn btn-sm btn-outline-primary btn-print">
                    <i class="bi bi-printer"></i>
                </button>
            </div>
            <div class="card-body">
                <?php if ($popular_result->num_rows > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php $rank = 1; while ($row = $popular_result->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-primary me-2"><?php echo $rank; ?></span>
                                    <strong><?php echo htmlspecialchars($row['title']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['author']); ?></small>
                                </div>
                                <span class="badge bg-success"><?php echo $row['issue_count']; ?> times</span>
                            </div>
                        <?php $rank++; endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No book statistics available yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Active Students -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-trophy"></i> Most Active Students
                </h6>
                <button class="btn btn-sm btn-outline-primary btn-print">
                    <i class="bi bi-printer"></i>
                </button>
            </div>
            <div class="card-body">
                <?php if ($active_result->num_rows > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php $rank = 1; while ($row = $active_result->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-primary me-2"><?php echo $rank; ?></span>
                                    <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['roll_no']); ?></small>
                                </div>
                                <span class="badge bg-info"><?php echo $row['books_borrowed']; ?> books</span>
                            </div>
                        <?php $rank++; endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No student activity data available yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Monthly Statistics -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-graph-up"></i> Monthly Statistics
                </h6>
                <button class="btn btn-sm btn-outline-primary btn-print">
                    <i class="bi bi-printer"></i>
                </button>
            </div>
            <div class="card-body">
                <?php if ($monthly_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Issued</th>
                                    <th>Returned</th>
                                    <th>Active</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $monthly_result->fetch_assoc()): 
                                    $active = $row['issued_count'] - $row['returned_count'];
                                    $month_name = date('F Y', strtotime($row['month'] . '-01'));
                                ?>
                                    <tr>
                                        <td><?php echo $month_name; ?></td>
                                        <td><span class="badge bg-warning"><?php echo $row['issued_count']; ?></span></td>
                                        <td><span class="badge bg-success"><?php echo $row['returned_count']; ?></span></td>
                                        <td><span class="badge bg-info"><?php echo $active; ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No monthly data available for selected period.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Alerts Section -->
<div class="row">
    <!-- Overdue Books -->
    <div class="col-lg-6 mb-4">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">
                    <i class="bi bi-exclamation-triangle"></i> Overdue Books (<?php echo $overdue_result->num_rows; ?>)
                </h6>
            </div>
            <div class="card-body">
                <?php if ($overdue_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Student</th>
                                    <th>Days Overdue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                while ($row = $overdue_result->fetch_assoc()): 
                                    $issue_date = new DateTime($row['issue_date']);
                                    $today = new DateTime();
                                    $interval = $issue_date->diff($today);
                                    $days_overdue = $interval->days - 30;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><span class="badge bg-danger"><?php echo $days_overdue; ?></span></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No overdue books! Great job!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alert -->
    <div class="col-lg-6 mb-4">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0">
                    <i class="bi bi-exclamation-triangle"></i> Low Stock Books (<?php echo $low_stock_result->num_rows; ?>)
                </h6>
            </div>
            <div class="card-body">
                <?php if ($low_stock_result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Available</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $low_stock_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                                        <td>
                                            <?php if ($row['available'] == 0): ?>
                                                <span class="badge bg-danger">0</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning"><?php echo $row['available']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $row['quantity']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">All books have sufficient stock!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="bi bi-clock-history"></i> Recent Library Activity
        </h6>
        <button class="btn btn-sm btn-outline-primary btn-print">
            <i class="bi bi-printer"></i>
        </button>
    </div>
    <div class="card-body">
        <?php if ($recent_result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Activity</th>
                            <th>Book</th>
                            <th>Student</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $recent_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if ($row['activity'] == 'Book Issued'): ?>
                                        <span class="badge bg-warning">Book Issued</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Book Returned</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td>
                                    <?php 
                                    if ($row['status'] == 'issued') {
                                        echo format_date($row['issue_date']);
                                    } else {
                                        echo format_date($row['return_date']);
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">No recent activity found.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Export Options -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-download"></i> Export Reports
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-primary w-100 btn-export" data-type="overview">
                            <i class="bi bi-file-earmark-pdf"></i> Export Overview
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-success w-100 btn-export" data-type="books">
                            <i class="bi bi-file-earmark-excel"></i> Export Books
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-info w-100 btn-export" data-type="students">
                            <i class="bi bi-file-earmark-excel"></i> Export Students
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button class="btn btn-outline-warning w-100 btn-export" data-type="activity">
                            <i class="bi bi-file-earmark-excel"></i> Export Activity
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
