<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, role) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email'], $_POST['role']]);
    header("Location: index.php");
    exit;
}
?>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Role:
    <select name="role" required>
        <option value="Admin">Admin</option>
        <option value="User">User</option>
    </select><br><br>
    <button type="submit">Add</button>
</form>