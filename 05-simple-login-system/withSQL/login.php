<?php

try {
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE DATABASE IF NOT EXISTS login_system");

    $conn = new PDO("mysql:host=localhost;dbname=login_system", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL
    )");
    

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}


// $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
// $stmt->execute(["admin", password_hash("1234", PASSWORD_DEFAULT)]);


$message = "";

if(isset($_POST["login"])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $message = "Login Successful!";
        } else {
            $message = "Invalid Username or Password!";
        }
    } else {
        $message = "All fields  are required!";
    }

}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login System</title>
</head>
<body>

    <h2>Login</h2>

    <form action="" method="post">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <hr>

    <h3><?php echo $message; ?></h3>


</body>
</html>