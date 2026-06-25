<?php
session_start();

require_once('../services/CartServices.php');

if (isset($_GET['id'])) {
    removeFromCart($_GET['id']);
}

header('Location: ../borrow/borrow-cart.php');
exit();