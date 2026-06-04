<?php
/**
 * Delete a book (and its issue records via ON DELETE CASCADE).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM books WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    set_flash('success', 'Book deleted successfully.');
} else {
    set_flash('danger', 'Invalid book.');
}

header('Location: books.php');
exit;
