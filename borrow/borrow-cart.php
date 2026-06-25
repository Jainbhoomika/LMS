<?php
include('../config/database.php');
require_once('../services/BookServices.php');
require_once('../services/CartServices.php');
require_once('../services/MemberServices.php');
$cart = getCart();
foreach ($cart as $book_id) {
    $book = getBookById($conn, $book_id);
$members = getAllMembers($conn);
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $memberId = $_POST['member_id'];
    $_SESSION['selected_member'] = $memberId;
}
}
?>
<html>
    <head>
        <title>Borrow Cart</title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
    <h1>Borrow Cart</h1>

    <?php if (empty($cart)): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>

        <table border="1">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($cart as $book_id): ?>

                    <?php $book = getBookById($conn, $book_id); ?>

                    <tr>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= htmlspecialchars($book['isbn']) ?></td>

                        <td>
                            <a class="btn" id="remove-btn" href="../cart/remove-from-cart.php?id=<?= $book['book_id'] ?>"
                               onclick="return confirm('Remove this book from cart?')">
                                Remove
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>

        <br>

        <a class="btn" id="clear-btn" href="../cart/clear-cart.php"
           onclick="return confirm('Clear entire cart?')">
            Clear Cart
        </a>
    <?php endif; ?>
    <button type="button" id="showIssueFormBtn">
    Issue Books
</button>

<div id="issueForm" style="display:none;">
    <h3>Select Member</h3>

    <form action="issue-books.php" method="POST">

        <select name="member_id" required>
            <option value="">-- Select Member --</option>

            <?php foreach ($members as $member): ?>
                <option value="<?= $member['member_id'] ?>">
                    <?= htmlspecialchars($member['fullname']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit" name="issue_books">
            Confirm Issue
        </button>
    </form>
</div>
    <script src="../assets/script.js"></script>
</body>
</html>