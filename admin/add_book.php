<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Add New Book";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = clean_input($_POST['title']);
    $author = clean_input($_POST['author']);
    $category = clean_input($_POST['category']);
    $isbn = clean_input($_POST['isbn']);
    $quantity = clean_input($_POST['quantity']);
    
    // Validate input
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Book title is required.";
    }
    
    if (empty($author)) {
        $errors[] = "Author name is required.";
    }
    
    if (empty($category)) {
        $errors[] = "Category is required.";
    }
    
    if (empty($isbn)) {
        $errors[] = "ISBN number is required.";
    }
    
    if (empty($quantity) || !is_numeric($quantity) || $quantity < 1) {
        $errors[] = "Quantity must be a positive number.";
    }
    
    // Check if ISBN already exists
    $check_sql = "SELECT id FROM books WHERE isbn = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $isbn);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "A book with this ISBN already exists.";
    }
    
    if (empty($errors)) {
        // Insert new book
        $sql = "INSERT INTO books (title, author, category, isbn, quantity, available) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssii", $title, $author, $category, $isbn, $quantity, $quantity);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Book added successfully!";
            header("Location: manage_books.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Error adding book: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
}

// Get categories for dropdown
$categories = [
    'Computer Science',
    'Database',
    'Networking',
    'AI/ML',
    'Software Engineering',
    'Web Development',
    'Mathematics',
    'Physics',
    'Chemistry',
    'Biology',
    'Literature',
    'History',
    'Geography',
    'Economics',
    'Management',
    'Other'
];
?>

<?php require_once '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle"></i> Add New Book
                </h5>
                <a href="manage_books.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Books
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="add_book.php" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   placeholder="Enter book title" required value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                            <div class="invalid-feedback">
                                Please enter book title.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author Name *</label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   placeholder="Enter author name" required value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>">
                            <div class="invalid-feedback">
                                Please enter author name.
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat; ?>" <?php echo (isset($_POST['category']) && $_POST['category'] == $cat) ? 'selected' : ''; ?>>
                                        <?php echo $cat; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                Please select a category.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="isbn" class="form-label">ISBN Number *</label>
                            <input type="text" class="form-control" id="isbn" name="isbn" 
                                   placeholder="Enter ISBN number" required value="<?php echo isset($_POST['isbn']) ? htmlspecialchars($_POST['isbn']) : ''; ?>">
                            <div class="form-text">Enter a unique ISBN number for this book.</div>
                            <div class="invalid-feedback">
                                Please enter ISBN number.
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Quantity *</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   placeholder="Enter quantity" min="1" required value="<?php echo isset($_POST['quantity']) ? htmlspecialchars($_POST['quantity']) : '1'; ?>">
                            <div class="form-text">Number of copies available in the library.</div>
                            <div class="invalid-feedback">
                                Please enter a valid quantity (minimum 1).
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Available Copies</label>
                            <div class="form-control-plaintext">
                                <span class="badge bg-success">Will be equal to quantity</span>
                            </div>
                            <div class="form-text">New books will have all copies available initially.</div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="manage_books.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Book Information Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-info-circle"></i> Book Information Guidelines
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>ISBN Format:</h6>
                        <ul class="small text-muted">
                            <li>ISBN-10: 10 digits (e.g., 0123456789)</li>
                            <li>ISBN-13: 13 digits (e.g., 978-0123456789)</li>
                            <li>Must be unique for each book</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Categories:</h6>
                        <ul class="small text-muted">
                            <li>Select the most appropriate category</li>
                            <li>Choose "Other" if none match</li>
                            <li>Categories help in book organization</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
