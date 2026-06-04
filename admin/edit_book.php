<?php
/**
 * Edit Book Details
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Edit Book";

// Get book ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id == 0) {
    $_SESSION['error_message'] = "Invalid book ID.";
    header("Location: manage_books.php");
    exit();
}

// Fetch book details
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    $_SESSION['error_message'] = "Book not found.";
    header("Location: manage_books.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = clean_input($_POST['title']);
    $author = clean_input($_POST['author']);
    $category = clean_input($_POST['category']);
    $isbn = clean_input($_POST['isbn']);
    $quantity = intval($_POST['quantity']);

    if (empty($title) || empty($author) || empty($category) || empty($isbn) || $quantity < 1) {
        $_SESSION['error_message'] = "Please fill all fields correctly.";
    } else {
        // Check ISBN uniqueness (exclude current book)
        $check = $conn->prepare("SELECT id FROM books WHERE isbn = ? AND id != ?");
        $check->bind_param("si", $isbn, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $_SESSION['error_message'] = "Another book with this ISBN already exists.";
        } else {
            // Calculate available: available = quantity - (quantity_old - available_old)
            $issued_count = $book['quantity'] - $book['available'];
            $new_available = $quantity - $issued_count;
            if ($new_available < 0) $new_available = 0;

            $stmt = $conn->prepare("UPDATE books SET title=?, author=?, category=?, isbn=?, quantity=?, available=? WHERE id=?");
            $stmt->bind_param("ssssiis", $title, $author, $category, $isbn, $quantity, $new_available, $id);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Book updated successfully!";
                header("Location: manage_books.php");
                exit();
            } else {
                $_SESSION['error_message'] = "Error updating book.";
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="row justify-content-center fade-in">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Book</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="edit_book.php?id=<?php echo $id; ?>" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo htmlspecialchars($book['title']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control" id="author" name="author" required
                                   value="<?php echo htmlspecialchars($book['author']); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <?php
                                $categories = ['Computer Science', 'Database', 'Networking', 'AI/ML', 'Web Development', 'Software Engineering', 'Mathematics', 'Physics', 'Literature', 'Other'];
                                foreach ($categories as $cat):
                                ?>
                                    <option value="<?php echo $cat; ?>" <?php echo ($book['category'] == $cat) ? 'selected' : ''; ?>><?php echo $cat; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="isbn" class="form-label">ISBN *</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" required
                                   value="<?php echo htmlspecialchars($book['isbn']); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" required
                                   value="<?php echo $book['quantity']; ?>">
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Book
                        </button>
                        <a href="manage_books.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
