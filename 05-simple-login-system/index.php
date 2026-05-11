<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Login</title>
</head>
<body>
    <h2>Login Form</h2>
    
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password"><br><br>

        <input type="submit" name="login" value="Login">
    </form>

    <?php
    // hardcoded credentials
    $correctUsername = "admin";
    $correctPassword = "1234";
    
    // check if form is submitted
    if(isset($_POST['login'])){

        // get form data
        $username = $_POST['username'];
        $password = $_POST['password'];

        // Validate inputs
        if(empty($username) || empty($password)){
            echo "<p style='color:red;'>Please fill in all fields</p>";
        }
        // check credentials
        elseif ($username === $correctUsername && $password === $correctPassword){
            echo "<p style='color:green;'>Login Successful</p>";
        }
        else{
            echo"<p style='color:red;'>Invalid Username or Password</p>";
        }
    }
    ?>
</body>
</html>