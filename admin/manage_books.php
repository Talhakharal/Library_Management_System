<?php
/**
 * Manage Books - View, search, and delete books
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Manage Books";

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if book is currently issued
    $check = $conn->prepare("SELECT COUNT(*) as cnt FROM issued_books WHERE book_id = ? AND status = 'issued'");
    $check->bind_param("i", $id);
    $check->execute();
    $check_result = $check->get_result()->fetch_assoc();

    if ($check_result['cnt'] > 0) {
        $_SESSION['error_message'] = "Cannot delete book - it is currently issued to a student.";
    } else {
        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Book deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting book.";
        }
    }
    header("Location: manage_books.php");
    exit();
}

// Fetch all books
$sql = "SELECT * FROM books ORDER BY title ASC";
$books = $conn->query($sql);

require_once '../includes/header.php';
?>

<div class="card fade-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-book"></i> All Books</h5>
        <a href="add_book.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Add New Book
        </a>
    </div>
    <div class="card-body">
        <!-- Search -->
        <div class="mb-3">
            <input type="text" class="form-control" id="searchBooks" placeholder="Search books..."
                   onkeyup="filterTable('searchBooks', 'booksTable')">
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="booksTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>ISBN</th>
                        <th>Qty</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($row = $books->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['author']); ?></td>
                        <td><span class="badge bg-info"><?php echo htmlspecialchars($row['category']); ?></span></td>
                        <td><small><?php echo htmlspecialchars($row['isbn']); ?></small></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>
                            <?php if ($row['available'] > 0): ?>
                                <span class="badge bg-success"><?php echo $row['available']; ?></span>
                            <?php else: ?>
                                <span class="badge bg-danger">0</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="edit_book.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="manage_books.php?delete=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirmDelete('Are you sure you want to delete this book?')" title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
