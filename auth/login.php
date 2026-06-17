<?php
session_start();
include('../config/database.php');
$nameErr = $passErr = "";
$username = $password = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["username"])) {
        $nameErr = "Username is Required";
    } else {
        $username = test_input($_POST["username"]);
        if (!preg_match("/^[a-zA-Z_']*$/", $username)) {
            $nameErr = "Only letters and underscores are allowed";
        }
    }
    if (empty($_POST["password"])) {
        $passErr = "Password is Required";
    } else {
        $password = test_input($_POST["password"]);  
        if (!preg_match("/^[a-zA-Z0-9@_']*$/", $password)) {
            $passErr = "Only letters, numbers, @, and underscores are allowed";
        }
    }
}
if (!empty($username) && !empty($password)) {
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if ($password == $user['password']) {
            echo "Login Successful";
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role'];
            header("Location: ../dashboard/dashboard.php");
            exit();
        } else {
        $passErr =  "Invalid Password ";
    }
    } else {
        $nameErr =  "Invalid Username";
    }

}
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login to LMS</title>
        <link rel="stylesheet" href="../assets/style.css">
    </head>
    <body>
        <div class="form-container">
        <h1>Login to LMS</h1>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            Username: <input type="text" name="username" value="<?php echo $username;?>">
            <span class="error">* <?php echo $nameErr;?> </span><br><br>
            
            Password: <input type="password" name="password">
            <span class="error">* <?php echo $passErr;?> </span><br><br>
            
            <button type="submit"> Login </button>  
        </form> 
        </div>
    </body>
</html>