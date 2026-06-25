<?php
session_start();

require_once('../services/CartServices.php');
clearCart();
header('Location: ../books/list-books.php');
exit();