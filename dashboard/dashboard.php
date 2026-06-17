<?php
session_start();
include('../config/database.php');
if(isset($_SESSION["username"])) {
    $combined_query = "
        SELECT 
            (SELECT COUNT(*) FROM books) AS total_books,
            (SELECT COUNT(*) FROM members) AS total_members,
            (SELECT COUNT(*) FROM borrow_records WHERE borrow_status != 'RETURNED') AS total_borrows
    ";

    $result = $conn->query($combined_query);
    $stats = $result->fetch_assoc();

    // Access them using a single array:
    $total_books = $stats['total_books'];
    $total_members = $stats['total_members'];
    $total_borrows = $stats['total_borrows'];
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Library Management System</title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
        <h1>Welcome to Library Management System</h1>
        <div class="dashboard-grid">
            <div class="dash-card">
                <h3>Total Books</h3>
                <p><?php echo $total_books ?></p>
            </div>
            <div class="dash-card">
                <h3>Members</h3>
                <p><?php echo $total_members ?></p>
            </div>
            <div class="dash-card">
                <h3>Active Borrow Records</h3>
                <p><?php echo $total_borrows ?></p>
            </div>
        </div>
        <a href="../books/list-books.php" class="btn">View Books</a>  
    </body>
</html>