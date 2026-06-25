<?php
session_start();
require_once('../config/database.php');
require_once('../services/CartServices.php');

if (isset($_GET['id'])) {
    addToCart($conn, $_GET['id']);
}

header("Location: ../books/list-books.php");
exit();
?>