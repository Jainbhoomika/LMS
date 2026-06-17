<?php
require_once('../auth/auth_check.php');
require_once('../services/BookServices.php');
include('../config/database.php');

$titleErr = $authorErr = $isbnErr = $copiesErr =  $yearErr = "";   
$title = $author = $isbn = $publisher = "";
$total_copies = $year = 0;
$hasError = false;
$currentYear = (int)date('Y');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["title"])) {
        $titleErr = "Title is Required";
        $hasError = true;
    } else {
        $title = test_input($_POST["title"]);
    }
    if (empty($_POST["author"])) {
        $authorErr = "Author is Required";
        $hasError = true;
    } else {
        $author = test_input($_POST["author"]);
    }
    if (empty($_POST["isbn"])) {
        $isbnErr = "ISBN is Required";    
    }  else {
        $isbn = test_input($_POST["isbn"]);
    }
    if (!preg_match("/^[0-9]*$/", $isbn)) {
            $isbnErr = "Only numbers are allowed";
            $hasError = true;
        }
    $publisher = test_input($_POST["publisher"]);
    if ($_POST["year"] > $currentYear) {
        $yearErr = "Publication year cannot be in the future";
        $hasError = true;
    }
    if (empty($_POST["total_copies"])) {
        $copiesErr = "Total Copies is Required";
        $hasError = true;
    }
    if ($_POST["total_copies"] < 1) {
        $copiesErr = "Total Copies must be at least 1";
        $hasError = true;
    } else {
        $total_copies = (int)$_POST["total_copies"];
    }
     if ($_POST["year"] < 0) {
        $yearErr = "Publication year cannot be negative";
        $hasError = true;
    } else {
        $year = (int)$_POST["year"];
    }
    if (!$hasError) {
        $_SESSION['success'] = addBook($conn, $title, $author, $isbn, $publisher, $year, $total_copies);
        header("Location: list-books.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    
    <div class="form-container"> 
        <h1>Add New Book</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <div>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>
            <span class="error">* <?php echo $titleErr;?> </span><br><br>
        </div>
        <div>
            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>" required>
            <span class="error">* <?php echo $authorErr;?> </span><br><br>  
        </div>
        <div>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($isbn) ?>"required>
            <span class="error">* <?php echo $isbnErr;?> </span><br><br>
        </div>
        <div>
            <label for="publisher">Publisher</label>
            <input type="text" id="publisher" name="publisher" value="<?= htmlspecialchars($publisher) ?>"><br><br>
        </div>
        <div>
            <label for="year">Publication Year</label>
            <input type="number" id="year" name="year" min="0" max="2100" value="<?= htmlspecialchars($year) ?>">
            <span class="error">* <?php echo $yearErr;?> </span><br><br>
        </div>
        <div>
            <label for="total_copies">Total Copies</label>
            <input type="number" id="copies" name="total_copies" min="1" required value="<?= htmlspecialchars($total_copies) ?>">
            <span class="error">* <?php echo $copiesErr;?> </span><br><br>
        </div>
        <div>
            <button type="submit" >Add Book</button>
        </div>
    </form>
    </div>
</body>
</html>
