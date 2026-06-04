<?php
/**
 * Edit an existing book.
 *
 * When the total number of copies changes, the available count is adjusted
 * by the same delta so issued copies are not lost.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'Invalid book.');
    header('Location: books.php');
    exit;
}

// Handle update submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $author   = trim($_POST['author'] ?? '');
    $isbn     = trim($_POST['isbn'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $copies   = max(1, (int) ($_POST['total_copies'] ?? 1));

    // Fetch current values to compute the available-copies delta.
    $stmt = $conn->prepare('SELECT total_copies, available_copies FROM books WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($title === '' || $author === '') {
        set_flash('danger', 'Title and author are required.');
    } elseif ($current) {
        $delta        = $copies - (int) $current['total_copies'];
        $newAvailable = max(0, (int) $current['available_copies'] + $delta);

        $stmt = $conn->prepare(
            'UPDATE books SET title = ?, author = ?, isbn = ?, category = ?, total_copies = ?, available_copies = ? WHERE id = ?'
        );
        $stmt->bind_param('ssssiii', $title, $author, $isbn, $category, $copies, $newAvailable, $id);
        $stmt->execute();
        $stmt->close();
        set_flash('success', 'Book updated successfully.');
        header('Location: books.php');
        exit;
    }
}

// Load the book for the form.
$stmt = $conn->prepare('SELECT * FROM books WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    set_flash('danger', 'Book not found.');
    header('Location: books.php');
    exit;
}

$pageTitle = 'Edit Book';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-pencil-square"></i> Edit Book</div>
            <div class="card-body">
                <form method="post" action="edit_book.php">
                    <input type="hidden" name="id" value="<?php echo (int) $book['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="<?php echo e($book['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" name="author" class="form-control" value="<?php echo e($book['author']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control" value="<?php echo e($book['isbn']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control" value="<?php echo e($book['category']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Total Copies</label>
                        <input type="number" name="total_copies" class="form-control" min="1" value="<?php echo (int) $book['total_copies']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                    <a href="books.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
