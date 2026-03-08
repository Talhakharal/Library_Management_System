<?php
require_once '../includes/db.php';
check_admin_login();

$page_title = "Manage Students";

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $student_id = $_GET['delete'];
    
    // Check if student has issued books
    $check_sql = "SELECT COUNT(*) as issued_count FROM issued_books WHERE student_id = ? AND status = 'issued'";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("i", $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $check_row = $check_result->fetch_assoc();
    
    if ($check_row['issued_count'] > 0) {
        $_SESSION['error_message'] = "Cannot delete student. They have books currently issued.";
    } else {
        // Delete the student
        $delete_sql = "DELETE FROM students WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $student_id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['success_message'] = "Student deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting student: " . $conn->error;
        }
    }
    
    header("Location: students.php");
    exit();
}

// Handle add student form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_student') {
    $name = clean_input($_POST['name']);
    $roll_no = clean_input($_POST['roll_no']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    
    // Validate input
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Student name is required.";
    }
    
    if (empty($roll_no)) {
        $errors[] = "Roll number is required.";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    }
    
    // Check if roll number already exists
    $check_sql = "SELECT id FROM students WHERE roll_no = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $roll_no);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "A student with this roll number already exists.";
    }
    
    // Check if email already exists
    $check_sql = "SELECT id FROM students WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "A student with this email already exists.";
    }
    
    if (empty($errors)) {
        // Insert new student
        $sql = "INSERT INTO students (name, roll_no, email, phone) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $roll_no, $email, $phone);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Student added successfully!";
        } else {
            $_SESSION['error_message'] = "Error adding student: " . $conn->error;
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
    
    header("Location: students.php");
    exit();
}

// Handle search
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';

// Build query
$where_clause = "";
$params = [];
$types = '';

if (!empty($search)) {
    $where_clause = "WHERE name LIKE ? OR roll_no LIKE ? OR email LIKE ? OR phone LIKE ?";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param];
    $types = 'ssss';
}

// Get students
$sql = "SELECT * FROM students $where_clause ORDER BY name ASC";
$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<?php require_once '../includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Manage Students</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-person-plus"></i> Add New Student
            </button>
        </div>
    </div>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="students.php" class="row g-3">
            <div class="col-md-10">
                <label for="search" class="form-label">Search Students</label>
                <input type="text" class="form-control search-input" id="search" name="search" 
                       placeholder="Search by name, roll number, email, or phone..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-people"></i> Students List
            <span class="badge bg-primary ms-2"><?php echo $result->num_rows; ?> Students</span>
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
                            <th>Name</th>
                            <th>Roll Number</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Books Issued</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): 
                            // Get issued books count for this student
                            $issued_sql = "SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'issued'";
                            $issued_stmt = $conn->prepare($issued_sql);
                            $issued_stmt->bind_param("i", $row['id']);
                            $issued_stmt->execute();
                            $issued_result = $issued_stmt->get_result();
                            $issued_count = $issued_result->fetch_assoc()['count'];
                        ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo htmlspecialchars($row['roll_no']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                <td>
                                    <?php if ($issued_count > 0): ?>
                                        <span class="badge bg-warning"><?php echo $issued_count; ?> Books</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">0 Books</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="issue_book.php?student_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success" title="Issue Book">
                                            <i class="bi bi-box-arrow-right"></i>
                                        </a>
                                        <a href="student_history.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-info" title="View History">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                        <a href="students.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete" title="Delete">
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
                <i class="bi bi-people" style="font-size: 4rem; color: #6c757d;"></i>
                <h4 class="mt-3 text-muted">No Students Found</h4>
                <p class="text-muted">
                    <?php if (!empty($search)): ?>
                        No students match your search criteria. Try different search terms.
                                            <?php else: ?>
                        No students have been registered yet.
                    <?php endif; ?>
                </p>
                <?php if (empty($search)): ?>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        <i class="bi bi-person-plus"></i> Add Your First Student
                    </button>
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
                <p class="card-text">Total Students</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <?php 
        $result->data_seek(0);
        $total_issued = 0;
        while ($row = $result->fetch_assoc()) {
            $issued_sql = "SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'issued'";
            $issued_stmt = $conn->prepare($issued_sql);
            $issued_stmt->bind_param("i", $row['id']);
            $issued_stmt->execute();
            $issued_result = $issued_stmt->get_result();
            $total_issued += $issued_result->fetch_assoc()['count'];
        }
        ?>
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning"><?php echo $total_issued; ?></h5>
                <p class="card-text">Books Currently Issued</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <?php 
        $active_students_sql = "SELECT COUNT(DISTINCT student_id) as count FROM issued_books WHERE status = 'issued'";
        $active_result = $conn->query($active_students_sql);
        $active_count = $active_result->fetch_assoc()['count'];
        ?>
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success"><?php echo $active_count; ?></h5>
                <p class="card-text">Active Students</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <?php 
        $inactive_count = $result->num_rows - $active_count;
        ?>
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-secondary"><?php echo $inactive_count; ?></h5>
                <p class="card-text">Inactive Students</p>
            </div>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus"></i> Add New Student
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="students.php" class="needs-validation" novalidate>
                <input type="hidden" name="action" value="add_student">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   placeholder="Enter student name" required>
                            <div class="invalid-feedback">Please enter student name.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="roll_no" class="form-label">Roll Number *</label>
                            <input type="text" class="form-control" id="roll_no" name="roll_no" 
                                   placeholder="Enter roll number" required>
                            <div class="invalid-feedback">Please enter roll number.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Enter email address" required>
                            <div class="invalid-feedback">Please enter a valid email.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   placeholder="Enter phone number" required>
                            <div class="invalid-feedback">Please enter phone number.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Add Student
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
