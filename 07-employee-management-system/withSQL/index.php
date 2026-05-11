<?php 

try {
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE DATABASE IF NOT EXISTS employee_manage");

    $conn = new PDO("mysql:host=localhost;dbname=employee_manage", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        position VARCHAR(255) NOT NULL
    )");

    
} catch (PDOException $e) {
    die("Error : " . $e->getMessage());

}

if (isset($_POST["add"])) {
    $stmt = $conn->prepare("INSERT INTO employees (name, position) VALUES (?, ?)");
    $stmt->execute([$_POST["name"], $_POST["position"]]);

    echo "Employee added successfully!";
    
}

if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE employees SET name=?, position=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['position'], $_POST['id']]);

    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
    $stmt->execute([$_GET['delete']]);

    header("Location: index.php");
    exit;
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
</head>
<body>
    

<?php 

if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}


?>




<form action="" method="post">
    <input type="hidden" name="id" value="<?=$editUser['id'] ?? ''?>">
    Name: <input type="text" name="name" value="<?=$editUser['name'] ?? ''?>" required><br><br>
    Position: <input type="text" name="position" value="<?=$editUser['position'] ?? ''?>"required><br><br>

    <button type="submit" name="<?= isset($editUser) ? 'update' : 'add' ?>">
    <?= isset($editUser) ? 'Update' : 'Add' ?>
    </button>
</form>




<!-- fetching data -->
<h2>Employee list</h2>

<table border="1">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Position</th>
        <th>Action</th>
    </tr>
    <?php 
    $stmt = $conn->query("SELECT * FROM employees");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    ?>
    <tr>
        <td><?=$row['id']?></td>
        <td><?=$row['name']?></td>
        <td><?=$row['position']?></td>
        <td>
            <a href="?edit=<?=$row['id']; ?>">Edit</a>
            <a href="?delete=<?=$row['id']; ?>">Delete</a>
        </td>
    </tr>

    <?php } ?> 

</table>


</body>
</html>