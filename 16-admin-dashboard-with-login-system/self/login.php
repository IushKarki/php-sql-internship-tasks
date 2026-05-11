<?php
session_start();

// login

if (isset($_POST['login'])) {
    $_SESSION['logged_in'] = true;
    $_SESSION['username'] = $_POST['username'];

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    
    <h2>Login</h2>

    <form action="" method="post">
        Username:
        <input type="text" name="username" required><br><br>


        <button type="submit" name="login">Login</button>
    </form>




</body>
</html>