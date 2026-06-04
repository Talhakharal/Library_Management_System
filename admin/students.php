<?php
/**
 * Student management: add a new student and list all students.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

// Handle "add student" submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollNo     = trim($_POST['roll_no'] ?? '');
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if ($rollNo === '' || $name === '') {
        set_flash('danger', 'Roll number and name are required.');
    } else {
        // Ensure the roll number is unique.
        $check = $conn->prepare('SELECT id FROM students WHERE roll_no = ?');
        $check->bind_param('s', $rollNo);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            set_flash('danger', 'A student with that roll number already exists.');
        } else {
            $stmt = $conn->prepare(
                'INSERT INTO students (roll_no, name, email, phone, department) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->bind_param('sssss', $rollNo, $name, $email, $phone, $department);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Student added successfully.');
        }
    }
    header('Location: students.php');
    exit;
}

$students = $conn->query('SELECT * FROM students ORDER BY id DESC');

$pageTitle = 'Students';
include __DIR__ . '/../includes/header.php';
?>

<div class="row g-4">
    <!-- Add student form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-person-plus"></i> Add New Student</div>
            <div class="card-body">
                <form method="post" action="students.php">
                    <div class="mb-3">
                        <label class="form-label">Roll No</label>
                        <input type="text" name="roll_no" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save"></i> Save Student</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Student list -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-people"></i> All Students</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($students && $students->num_rows > 0): ?>
                            <?php while ($s = $students->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo (int) $s['id']; ?></td>
                                    <td><?php echo e($s['roll_no']); ?></td>
                                    <td><?php echo e($s['name']); ?></td>
                                    <td><?php echo e($s['email']); ?></td>
                                    <td><?php echo e($s['phone']); ?></td>
                                    <td><?php echo e($s['department']); ?></td>
                                    <td class="text-end">
                                        <a href="edit_student.php?id=<?php echo (int) $s['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                        <a href="delete_student.php?id=<?php echo (int) $s['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">No students found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
