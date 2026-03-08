<?php
require_once '../includes/db.php';
check_admin_login();

// Get book ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid book ID.";
    header("Location: manage_books.php");
    exit();
}

$book_id = $_GET['id'];

// Get book details
$sql = "SELECT * FROM books WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error_message'] = "Book not found.";
    header("Location: manage_books.php");
    exit();
}

$book = $result->fetch_assoc();
$page_title = "Edit Book - " . $book['title'];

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
    
    // Check if ISBN already exists (excluding current book)
    $check_sql = "SELECT id FROM books WHERE isbn = ? AND id != ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("si", $isbn, $book_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "Another book with this ISBN already exists.";
    }
    
    // Check if quantity is less than issued copies
    $issued_count = $book['quantity'] - $book['available'];
    if ($quantity < $issued_count) {
        $errors[] = "Quantity cannot be less than already issued copies (" . $issued_count . ").";
    }
    
    if (empty($errors)) {
        // Calculate new available count
        $new_available = $quantity - $issued_count;
        
        // Update book
        $sql = "UPDATE books SET title = ?, author = ?, category = ?, isbn = ?, quantity = ?, available = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssiiii", $title, $author, $category, $isbn, $quantity, $new_available, $book_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Book updated successfully!";
            header("Location: manage_books.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Error updating book: " . $conn->error;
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
                    <i class="bi bi-pencil"></i> Edit Book
                </h5>
                <a href="manage_books.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Books
                </a>
            </div>
            <div class="card-body">
                <form method="POST" action="edit_book.php?id=<?php echo $book_id; ?>" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Book Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   placeholder="Enter book title" required value="<?php echo htmlspecialchars($book['title']); ?>">
                            <div class="invalid-feedback">
                                Please enter book title.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author Name *</label>
                            <input type="text" class="form-control" id="author" name="author" 
                                   placeholder="Enter author name" required value="<?php echo htmlspecialchars($book['author']); ?>">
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
                                    <option value="<?php echo $cat; ?>" <?php echo ($book['category'] == $cat) ? 'selected' : ''; ?>>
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
                                   placeholder="Enter ISBN number" required value="<?php echo htmlspecialchars($book['isbn']); ?>">
                            <div class="form-text">Enter a unique ISBN number for this book.</div>
                            <div class="invalid-feedback">
                                Please enter ISBN number.
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Total Quantity *</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" 
                                   placeholder="Enter quantity" min="<?php echo ($book['quantity'] - $book['available']); ?>" 
                                   required value="<?php echo htmlspecialchars($book['quantity']); ?>">
                            <div class="form-text">Total number of copies in the library.</div>
                            <div class="invalid-feedback">
                                Please enter a valid quantity.
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Current Status</label>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">Available:</small><br>
                                    <span class="badge bg-success"><?php echo $book['available']; ?></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Issued:</small><br>
                                    <span class="badge bg-warning"><?php echo $book['quantity'] - $book['available']; ?></span>
                                </div>
                            </div>
                            <div class="form-text mt-2">
                                <?php 
                                $issued_count = $book['quantity'] - $book['available'];
                                if ($issued_count > 0) {
                                    echo "<span class='text-warning'>Minimum quantity: $issued_count (already issued)</span>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="manage_books.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Book
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Book History -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="bi bi-clock-history"></i> Book Issue History
                </h6>
            </div>
            <div class="card-body">
                <?php
                $history_sql = "SELECT ib.*, s.name as student_name, s.roll_no 
                               FROM issued_books ib 
                               JOIN students s ON ib.student_id = s.id 
                               WHERE ib.book_id = ? 
                               ORDER BY ib.issue_date DESC";
                $history_stmt = $conn->prepare($history_sql);
                $history_stmt->bind_param("i", $book_id);
                $history_stmt->execute();
                $history_result = $history_stmt->get_result();
                
                if ($history_result->num_rows > 0):
                ?>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $history_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($row['student_name']); ?><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['roll_no']); ?></small>
                                        </td>
                                        <td><?php echo format_date($row['issue_date']); ?></td>
                                        <td><?php echo format_date($row['return_date']); ?></td>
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
                    <p class="text-muted text-center">No issue history found for this book.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
