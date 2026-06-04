<?php
/**
 * Book management: add a new book and list all books.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Handle "add book" submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $author   = trim($_POST['author'] ?? '');
    $isbn     = trim($_POST['isbn'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $copies   = max(1, (int) ($_POST['total_copies'] ?? 1));

    if ($title === '' || $author === '') {
        set_flash('danger', 'Title and author are required.');
    } else {
        $stmt = $conn->prepare(
            'INSERT INTO books (title, author, isbn, category, total_copies, available_copies)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssii', $title, $author, $isbn, $category, $copies, $copies);
        $stmt->execute();
        $stmt->close();
        set_flash('success', 'Book added successfully.');
    }
    header('Location: books.php');
    exit;
}

$books = $conn->query('SELECT * FROM books ORDER BY id DESC');

$pageTitle = 'Books';
include __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <!-- Add book form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-plus-circle"></i> Add New Book</div>
            <div class="card-body">
                <form method="post" action="books.php">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Copies</label>
                        <input type="number" name="total_copies" class="form-control" min="1" value="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save"></i> Save Book</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Book list -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-journals"></i> All Books</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Category</th>
                                <th>Available</th>
                                <th>Total</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($books && $books->num_rows > 0): ?>
                            <?php while ($b = $books->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo (int) $b['id']; ?></td>
                                    <td><?php echo e($b['title']); ?></td>
                                    <td><?php echo e($b['author']); ?></td>
                                    <td><?php echo e($b['category']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo (int) $b['available_copies']; ?></span></td>
                                    <td><?php echo (int) $b['total_copies']; ?></td>
                                    <td class="text-end">
                                        <a href="edit_book.php?id=<?php echo (int) $b['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <a href="delete_book.php?id=<?php echo (int) $b['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No books found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
