<?php
require_once('../config/database.php');
require_once('../services/BookServices.php');

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];
    $_SESSION['success'] = deleteBook($conn, $book_id);
    header("Location: list-books.php");
    exit();
}
?>