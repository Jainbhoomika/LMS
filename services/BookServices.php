<?php
function getAllBooks($conn) {
    $sql = "SELECT * FROM books";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $books = $result->fetch_all(MYSQLI_ASSOC); 
    return $books;
}

function getBookById($conn, $id) {
    $sql = "SELECT * FROM books WHERE book_id=?";
    $stmt = $conn->prepare($sql);
    $stmt -> bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    return $book;
}

function addBook($conn, $title, $author, $isbn, $publisher_name, $pub_year, $total_copies) {
    $avl_copies = $total_copies;
    $output = "";
    if (checkisbn($conn, $isbn)) {
        $sql = "INSERT INTO books (
        title,
        author,
        isbn,
        publisher_name,
        pub_year,
        total_copies, 
        avl_copies) VALUES (?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt -> bind_param('ssssiii', $title, $author, $isbn, $publisher_name, $pub_year, $total_copies, $avl_copies);
        $stmt->execute();
        $output = "Book Added Successfully.";
    } else {
        $output = "Book already Exists!";
    } 
    return $output;
}  
function checkisbn($conn, $isbn) {
    $sql = "SELECT book_id FROM books WHERE isbn=?";
    $stmt = $conn->prepare($sql);
    $stmt -> bind_param('s', $isbn);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_all(MYSQLI_ASSOC); 
    return empty($book);
}

function deleteBook($conn, $book_id) {
    $sql = "DELETE FROM books WHERE book_id=?";
    $stmt = $conn->prepare($sql);
    $stmt -> bind_param('i', $book_id);
    $stmt->execute();
    return "Book Deleted successfully!";   
}
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
        }

function updateAvailableCopies($conn, $bookId)
{
    $sql = "
        UPDATE books
        SET avl_copies = avl_copies - 1
        WHERE book_id = ?
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $bookId);

    return $stmt->execute();
}
?>
