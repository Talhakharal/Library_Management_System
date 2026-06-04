<?php
/**
 * Add New Book
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Add New Book";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = clean_input($_POST['title']);
    $author = clean_input($_POST['author']);
    $category = clean_input($_POST['category']);
    $isbn = clean_input($_POST['isbn']);
    $quantity = intval($_POST['quantity']);

    // Validation
    if (empty($title) || empty($author) || empty($category) || empty($isbn) || $quantity < 1) {
        $_SESSION['error_message'] = "Please fill all fields correctly.";
    } else {
        // Check if ISBN already exists
        $check = $conn->prepare("SELECT id FROM books WHERE isbn = ?");
        $check->bind_param("s", $isbn);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $_SESSION['error_message'] = "A book with this ISBN already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO books (title, author, category, isbn, quantity, available) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssii", $title, $author, $category, $isbn, $quantity, $quantity);
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Book added successfully!";
                header("Location: manage_books.php");
                exit();
            } else {
                $_SESSION['error_message'] = "Error adding book: " . $conn->error;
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
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Book</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="add_book.php" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required
                                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author *</label>
                            <input type="text" class="form-control" id="author" name="author" required
                                   value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <option value="Computer Science">Computer Science</option>
                                <option value="Database">Database</option>
                                <option value="Networking">Networking</option>
                                <option value="AI/ML">AI/ML</option>
                                <option value="Web Development">Web Development</option>
                                <option value="Software Engineering">Software Engineering</option>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Physics">Physics</option>
                                <option value="Literature">Literature</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="isbn" class="form-label">ISBN *</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" required
                                   value="<?php echo isset($_POST['isbn']) ? htmlspecialchars($_POST['isbn']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Add Book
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
