<?php
session_start();
require_once('../config/database.php');
require_once('../services/BookServices.php');
if (!isset($_SESSION["username"])) {
    header("Location: ../auth/login.php");
    exit();
}
if (isset($_SESSION['success'])) {
    echo $_SESSION['success'];
    unset($_SESSION['success']);
}
$books = getAllBooks($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Books List</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<h1>Books</h1>
<a href="../books/add-book.php" class='btn'>Add Book</a>

<?php if (empty($books)): ?>

    <p>No books found.</p>

<?php else: ?>
    <table border="1">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Publisher</th>
            <th>Year</th>
            <th>Available Copies</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars($book['title']) ?></td>
                <td><?= htmlspecialchars($book['author']) ?></td>
                <td><?= htmlspecialchars($book['isbn']) ?></td>
                <td><?= htmlspecialchars($book['publisher_name']) ?></td>
                <td><?= htmlspecialchars($book['pub_year']) ?></td>
                <td><?= htmlspecialchars($book['avl_copies']) ?></td>
                <td>
                    <a
                        href="../books/delete-book.php?id=<?= $book['book_id'] ?>"
                        onclick="return confirm('Are you sure you want to delete this book?')"
                        class='btn delete-btn'>
                        Delete
                        </a>
                </td>   
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html> 