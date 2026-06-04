<?php
/**
 * Student Management - Add, edit, delete, and view students
 */
require_once '../config/db.php';
check_admin_login();

$page_title = "Students";

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if student has issued books
    $check = $conn->prepare("SELECT COUNT(*) as cnt FROM issued_books WHERE student_id = ? AND status = 'issued'");
    $check->bind_param("i", $id);
    $check->execute();
    $check_result = $check->get_result()->fetch_assoc();

    if ($check_result['cnt'] > 0) {
        $_SESSION['error_message'] = "Cannot delete student - they have books currently issued.";
    } else {
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Student deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting student.";
        }
    }
    header("Location: students.php");
    exit();
}

// Handle Add/Edit student
$edit_student = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $edit_student = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean_input($_POST['name']);
    $roll_no = clean_input($_POST['roll_no']);
    $email = clean_input($_POST['email']);
    $phone = clean_input($_POST['phone']);
    $department = clean_input($_POST['department']);
    $student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;

    if (empty($name) || empty($roll_no) || empty($email) || empty($phone)) {
        $_SESSION['error_message'] = "Please fill all required fields.";
    } else {
        if ($student_id > 0) {
            // Update existing student
            $check = $conn->prepare("SELECT id FROM students WHERE roll_no = ? AND id != ?");
            $check->bind_param("si", $roll_no, $student_id);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $_SESSION['error_message'] = "Another student with this roll number already exists.";
            } else {
                $stmt = $conn->prepare("UPDATE students SET name=?, roll_no=?, email=?, phone=?, department=? WHERE id=?");
                $stmt->bind_param("sssssi", $name, $roll_no, $email, $phone, $department, $student_id);
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Student updated successfully!";
                } else {
                    $_SESSION['error_message'] = "Error updating student.";
                }
            }
        } else {
            // Add new student
            $check = $conn->prepare("SELECT id FROM students WHERE roll_no = ?");
            $check->bind_param("s", $roll_no);
            $check->execute();
            if ($check->get_result()->num_rows > 0) {
                $_SESSION['error_message'] = "A student with this roll number already exists.";
            } else {
                $stmt = $conn->prepare("INSERT INTO students (name, roll_no, email, phone, department) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $roll_no, $email, $phone, $department);
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Student added successfully!";
                } else {
                    $_SESSION['error_message'] = "Error adding student.";
                }
            }
        }
        header("Location: students.php");
        exit();
    }
}

// Fetch all students
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");

require_once '../includes/header.php';
?>

<!-- Add/Edit Student Form -->
<div class="row mb-4 fade-in">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus"></i>
                    <?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="students.php" class="needs-validation" novalidate>
                    <?php if ($edit_student): ?>
                        <input type="hidden" name="student_id" value="<?php echo $edit_student['id']; ?>">
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['name']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="roll_no" class="form-label">Roll Number *</label>
                            <input type="text" class="form-control" id="roll_no" name="roll_no" required
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['roll_no']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control" id="department" name="department"
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['department']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="phone" class="form-label">Phone *</label>
                            <input type="text" class="form-control" id="phone" name="phone" required
                                   value="<?php echo $edit_student ? htmlspecialchars($edit_student['phone']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-check-circle"></i>
                                <?php echo $edit_student ? 'Update' : 'Add Student'; ?>
                            </button>
                            <?php if ($edit_student): ?>
                                <a href="students.php" class="btn btn-secondary">Cancel</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Students List -->
<div class="card fade-in">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-people"></i> Student List</h5>
    </div>
    <div class="card-body">
        <div class="mb-3">
            <input type="text" class="form-control" id="searchStudents" placeholder="Search students..."
                   onkeyup="filterTable('searchStudents', 'studentsTable')">
        </div>
        <div class="table-responsive">
            <table class="table table-hover" id="studentsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($row = $students->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['roll_no']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo htmlspecialchars($row['department'] ?? '-'); ?></td>
                        <td>
                            <a href="students.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="students.php?delete=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirmDelete('Are you sure you want to delete this student?')" title="Delete">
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
