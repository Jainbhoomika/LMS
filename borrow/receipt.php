<?php
session_start();
if (
    !isset($_SESSION['receipt_member_id']) ||
    !isset($_SESSION['receipt_books'])
) {
    die("No receipt data found.");
}
$member = $_SESSION['receipt_member'];
$books = $_SESSION['receipt_books'];

$borrowDate = $_SESSION['receipt_borrow_date'];
$dueDate = $_SESSION['receipt_due_date'];
?>
<!DOCTYPE html>
<html>

<head>
    <title>Borrow Receipt</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="receipt">

    <h1>📚 Borrow Receipt</h1>

    <hr>

    <p>
        <strong>Member ID:</strong>
        <?= $member['member_id']; ?>
    </p>

    <p>
        <strong>Member Name:</strong>
        <?= htmlspecialchars($member['fullname']); ?>
    </p>

    <p>
        <strong>Borrow Date:</strong>
        <?= date('d-m-Y', strtotime($borrowDate)); ?>
    </p>

    <p>
        <strong>Due Date:</strong>
        <?= date('d-m-Y', strtotime($dueDate)); ?>
    </p>

    <h3>Books Issued</h3>

    <table>

        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Author</th>
        </tr>

        <?php foreach ($books as $book): ?>

    <tr>
        <td><?= $book['book_id']; ?></td>
        <td><?= htmlspecialchars($book['title']); ?></td>
        <td><?= htmlspecialchars($book['author']); ?></td>
    </tr>

<?php endforeach; ?>

    </table>

    <br>

    <strong>
        Total Books Issued:
        <?= count($books); ?>
    </strong>

    <br><br>

    <button onclick="window.print()">
        Print Receipt
    </button>

    <a class="btn" href="../dashboard/dashboard.php">
        Back To Dashboard
    </a>

</div>

</body>
</html>
