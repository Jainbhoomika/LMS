<?php
function createBorrowRecord($conn, $memberId, $bookId, $borrowDate, $dueDate) {
    $sql = "INSERT INTO borrow_records (member_id, book_id, borrow_date, due_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiss', $memberId, $bookId, $borrowDate, $dueDate);
    $stmt->execute();
}
?>