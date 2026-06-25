<?php
require_once('../services/BookServices.php');
function addToCart($conn, $bookId) {

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $book = getBookById($conn, $bookId);

    if ($book['avl_copies'] < 1) {
        $_SESSION['error'] = "Book is out of stock.";
        return false;
    }

    if (in_array($bookId, $_SESSION['cart'])) {
        $_SESSION['error'] =
            "You cannot borrow more than 1 copy of the same book.";
        return false;
    }

    $_SESSION['cart'][] = $bookId;

    $_SESSION['cart-success'] = "Book added to Borrow cart.";
    return true;
}

function getCart() {
    session_start();

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    return $_SESSION['cart'];
}

function clearCart() {
    session_start();
    $_SESSION['cart'] = [];
}

function removeFromCart($id) {
    session_start();

    if (isset($_SESSION['cart'])) {
        $key = array_search($id, $_SESSION['cart']);
        if ($key !== false) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex the array
        }
    }
}
?>