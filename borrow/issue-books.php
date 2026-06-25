<?php

session_start();
require_once('../config/database.php');
require_once('../services/BookServices.php');;
require_once('../services/MemberServices.php');
require_once('../services/BorrowServices.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $memberId = $_POST['member_id'];
    $borrowDate = date('Y-m-d');
    $dueDate = date('Y-m-d', strtotime('+10 days'));

    foreach ($_SESSION['cart'] as $bookId)
    {
        createBorrowRecord(
            $conn,
            $memberId,
            $bookId,
            $borrowDate,
            $dueDate
        );

        updateAvailableCopies(
            $conn,
            $bookId
        );
    }
$member = getMemberById($conn, $memberId);

$receiptBooks = [];

foreach ($_SESSION['cart'] as $bookId)
{
    $book = getBookById($conn, $bookId);

    $receiptBooks[] = $book;
}

$_SESSION['receipt_member'] = $member;
$_SESSION['receipt_books'] = $receiptBooks;

$_SESSION['receipt_borrow_date'] = $borrowDate;
$_SESSION['receipt_due_date'] = $dueDate;    unset($_SESSION['cart']);
    header('Location: receipt.php');
    exit();
}