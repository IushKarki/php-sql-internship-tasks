<?php 
require 'db.php';

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_GET['id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $update = $conn->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
    $update->execute([$_POST['name'], $_POST['email'], $_POST['role'], $_GET['id']]);
    header("Location: index.php");
    exit;
}

?>

<form action="" method="post">
    Name: <input type="text" name="name" value="<?= $user['name'] ?>" required><br><br>
    Email: <input type="email" name="email" value="<?= $user['email'] ?>" required><br><br> 
    Role:
    <select name="role">
        <option value="Admin" <?= $user['role']=="Admin" ?"selected":"" ?>>Admin</option>
        <option value="User" <?= $user['role']=="User" ?"selected":"" ?>>User</option>
    </select><br><br>
    <button type= "submit">Update</button>   
</form>