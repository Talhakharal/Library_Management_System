<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Manage Books";

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $book_id = $_GET['delete'];
    
    // Check if book is issued
    $check_sql = "SELECT COUNT(*) as issued_count FROM issued_books WHERE book_id = ? AND status = 'issued'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $book_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $check_row = $check_result->fetch_assoc();
    
    if ($check_row['issued_count'] > 0) {
        $_SESSION['error_message'] = "Cannot delete book. It is currently issued to students.";
    } else {
        // Delete the book
        $delete_sql = "DELETE FROM books WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $book_id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['success_message'] = "Book deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting book: " . $conn->error;
        }
    }
    
    header("Location: manage_books.php");
    exit();
}

// Handle search
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? clean_input($_GET['category']) : '';

// Build query
$where_conditions = [];
$params = [];
$types = '';

if (!empty($search)) {
    $where_conditions[] = "(title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'sss';
}

if (!empty($category_filter)) {
    $where_conditions[] = "category = ?";
    $params[] = $category_filter;
    $types .= 's';
}

$where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// Get books
$sql = "SELECT * FROM books $where_clause ORDER BY title ASC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

// Get categories for filter
$categories_sql = "SELECT DISTINCT category FROM books ORDER BY category ASC";
$categories_result = $conn->query($categories_sql);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row['category'];
}
?>

<?php require_once '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Books</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="add_book.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Book
            </a>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="manage_books.php" class="row g-3">
            <div class="col-md-5">
                <label for="search" class="form-label">Search Books</label>
                <input type="text" class="form-control search-input" id="search" name="search" 
                       placeholder="Search by title, author, or ISBN..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo ($category_filter == $cat) ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <a href="manage_books.php" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-clockwise"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Books Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-book"></i> Books List
            <span class="badge bg-primary ms-2"><?php echo $result->num_rows; ?> Books</span>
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
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Quantity</th>
                            <th>Available</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($row['author']); ?></td>
                                <td>
                                    <span class="badge bg-info"><?php echo htmlspecialchars($row['category']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td>
                                    <?php if ($row['available'] > 0): ?>
                                        <span class="badge bg-success"><?php echo $row['available']; ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?php echo $row['available']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $issued_count = $row['quantity'] - $row['available'];
                                    if ($issued_count == 0): ?>
                                        <span class="badge bg-success">Available</span>
                                    <?php elseif ($row['available'] > 0): ?>
                                        <span class="badge bg-warning">Partially Available</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">All Issued</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="edit_book.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="issue_book.php?book_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success" title="Issue Book">
                                            <i class="bi bi-box-arrow-right"></i>
                                        </a>
                                        <a href="manage_books.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #6c757d;"></i>
                <h4 class="mt-3 text-muted">No Books Found</h4>
                <p class="text-muted">
                    <?php if (!empty($search) || !empty($category_filter)): ?>
                        No books match your search criteria. Try different search terms.
                    <?php else: ?>
                        No books have been added to the library yet.
                    <?php endif; ?>
                </p>
                <?php if (empty($search) && empty($category_filter)): ?>
                    <a href="add_book.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Your First Book
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary"><?php echo $result->num_rows; ?></h5>
                <p class="card-text">Total Books</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <?php 
        $total_quantity = 0;
        $total_available = 0;
        $result->data_seek(0);
        while ($row = $result->fetch_assoc()) {
            $total_quantity += $row['quantity'];
            $total_available += $row['available'];
        }
        ?>
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success"><?php echo $total_available; ?></h5>
                <p class="card-text">Available Copies</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning"><?php echo $total_quantity - $total_available; ?></h5>
                <p class="card-text">Issued Copies</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-info"><?php echo count($categories); ?></h5>
                <p class="card-text">Categories</p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
