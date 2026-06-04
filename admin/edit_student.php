<?php
/**
 * Edit an existing student.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'Invalid student.');
    header('Location: students.php');
    exit;
}

// Handle update submission.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rollNo     = trim($_POST['roll_no'] ?? '');
    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $department = trim($_POST['department'] ?? '');

    if ($rollNo === '' || $name === '') {
        set_flash('danger', 'Roll number and name are required.');
    } else {
        // Make sure the roll number is not used by a different student.
        $check = $conn->prepare('SELECT id FROM students WHERE roll_no = ? AND id <> ?');
        $check->bind_param('si', $rollNo, $id);
        $check->execute();
        $taken = $check->get_result()->num_rows > 0;
        $check->close();

        if ($taken) {
            set_flash('danger', 'Another student already uses that roll number.');
        } else {
            $stmt = $conn->prepare(
                'UPDATE students SET roll_no = ?, name = ?, email = ?, phone = ?, department = ? WHERE id = ?'
            );
            $stmt->bind_param('sssssi', $rollNo, $name, $email, $phone, $department, $id);
            $stmt->execute();
            $stmt->close();
            set_flash('success', 'Student updated successfully.');
            header('Location: students.php');
            exit;
        }
    }
}

// Load the student for the form.
$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    set_flash('danger', 'Student not found.');
    header('Location: students.php');
    exit;
}

$pageTitle = 'Edit Student';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-pencil-square"></i> Edit Student</div>
            <div class="card-body">
                <form method="post" action="edit_student.php">
                    <input type="hidden" name="id" value="<?php echo (int) $student['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Roll No</label>
                        <input type="text" name="roll_no" class="form-control" value="<?php echo e($student['roll_no']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo e($student['name']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e($student['email']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo e($student['phone']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="<?php echo e($student['department']); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
                    <a href="students.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
