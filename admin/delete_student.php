<?php
/**
 * Delete a student (and their issue records via ON DELETE CASCADE).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    set_flash('success', 'Student deleted successfully.');
} else {
    set_flash('danger', 'Invalid student.');
}

header('Location: students.php');
exit;
