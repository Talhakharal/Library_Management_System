<?php
/**
 * Return a book.
 *
 * Calculates a fine for late returns (days late * FINE_PER_DAY), records the
 * return date and fine, marks the transaction as returned, and increments the
 * book's available-copies count.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'Invalid transaction.');
    header('Location: issued_books.php');
    exit;
}

// Load the active loan.
$stmt = $conn->prepare("SELECT * FROM issued_books WHERE id = ? AND status = 'issued'");
$stmt->bind_param('i', $id);
$stmt->execute();
$loan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$loan) {
    set_flash('danger', 'This loan was not found or has already been returned.');
    header('Location: issued_books.php');
    exit;
}

// Calculate fine based on how late the return is.
$returnDate = date('Y-m-d');
$due        = new DateTime($loan['due_date']);
$returned   = new DateTime($returnDate);
$fine       = 0.0;
if ($returned > $due) {
    $lateDays = (int) $returned->diff($due)->days;
    $fine     = $lateDays * FINE_PER_DAY;
}

// Record the return and restock the book atomically.
$conn->begin_transaction();
try {
    $stmt = $conn->prepare(
        "UPDATE issued_books SET return_date = ?, fine = ?, status = 'returned' WHERE id = ?"
    );
    $stmt->bind_param('sdi', $returnDate, $fine, $id);
    $stmt->execute();
    $stmt->close();

    $conn->query('UPDATE books SET available_copies = available_copies + 1 WHERE id = ' . (int) $loan['book_id']);
    $conn->commit();

    $msg = 'Book returned successfully.';
    if ($fine > 0) {
        $msg .= ' Late fine charged: Rs ' . number_format($fine, 2) . '.';
    }
    set_flash('success', $msg);
} catch (Throwable $ex) {
    $conn->rollback();
    set_flash('danger', 'Failed to process the return. Please try again.');
}

header('Location: issued_books.php');
exit;
