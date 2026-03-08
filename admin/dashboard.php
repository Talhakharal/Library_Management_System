<?php
require_once '../includes/db.php';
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
$result = $conn->query($sql);

// Get popular books (most issued)
$sql_popular = "SELECT b.title, b.author, COUNT(ib.id) as issue_count 
               FROM books b 
               LEFT JOIN issued_books ib ON b.id = ib.book_id 
               GROUP BY b.id 
               HAVING issue_count > 0 
               ORDER BY issue_count DESC 
               LIMIT 5";
$result_popular = $conn->query($sql_popular);

// Get books with low stock
$sql_low_stock = "SELECT * FROM books WHERE available <= 2 ORDER BY available ASC";
$result_low_stock = $conn->query($sql_low_stock);
?>

<?php require_once '../includes/header.php'; ?>

<!-- Dashboard Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-book"></i>
            </div>
            <div class="card-title">Total Books</div>
            <div class="card-number"><?php echo $total_books; ?></div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-card" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <div class="card-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="card-title">Total Students</div>
            <div class="card-number"><?php echo $total_students; ?></div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-icon">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <div class="card-title">Issued Books</div>
            <div class="card-number"><?php echo $issued_books; ?></div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="dashboard-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-icon">
                <i class="bi bi-box-arrow-in-left"></i>
            </div>
            <div class="card-title">Returned Books</div>
            <div class="card-number"><?php echo $returned_books; ?></div>
        </div>
    </div>
</div>

<!-- Dashboard Content -->
<div class="row">
    <!-- Recent Issued Books -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history"></i> Recent Issued Books
                </h5>
                <a href="issue_book.php" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-circle"></i> Issue New Book
                </a>
            </div>
            <div class="card-body">
                <?php if ($result->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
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
                                                <span class="badge bg-warning">Issued</span>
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
                    <div class="text-center py-4">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                        <p class="text-muted mt-3">No books issued yet.</p>
                        <a href="issue_book.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Issue Your First Book
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Popular Books -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-star"></i> Popular Books
                </h5>
            </div>
            <div class="card-body">
                <?php if ($result_popular->num_rows > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($row = $result_popular->fetch_assoc()): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($row['title']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['author']); ?></small>
                                </div>
                                <span class="badge bg-primary rounded-pill"><?php echo $row['issue_count']; ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="bi bi-star" style="font-size: 2rem; color: #6c757d;"></i>
                        <p class="text-muted mt-3">No book statistics available yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alert -->
<?php if ($result_low_stock->num_rows > 0): ?>
<div class="row">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0">
                    <i class="bi bi-exclamation-triangle"></i> Low Stock Alert
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">The following books are running low on stock:</p>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th>Author</th>
                                <th>Available</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result_low_stock->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                                    <td>
                                        <span class="badge bg-danger"><?php echo $row['available']; ?></span>
                                    </td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    <td>
                                        <a href="add_book.php" class="btn btn-sm btn-primary">
                                            <i class="bi bi-plus"></i> Add More
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="add_book.php" class="btn btn-outline-primary">
                                <i class="bi bi-plus-circle"></i> Add New Book
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="students.php" class="btn btn-outline-success">
                                <i class="bi bi-person-plus"></i> Add Student
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="issue_book.php" class="btn btn-outline-warning">
                                <i class="bi bi-box-arrow-right"></i> Issue Book
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="d-grid">
                            <a href="reports.php" class="btn btn-outline-info">
                                <i class="bi bi-graph-up"></i> View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
