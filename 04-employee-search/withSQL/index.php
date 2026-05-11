<?php

try { 
    
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE DATABASE IF NOT EXISTS employe_search");

    $conn = new PDO("mysql:host=localhost;dbname=employe_search", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL
    )");


} catch (PDOException $e) {
    die("Error : " . $e->getMessage());
}

$message = "";

if (isset($_POST['add'])) {

    $name = trim($_POST['employee_name']);

    if(!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO employees (name) VALUES (?)");
        $stmt->execute([$name]);

        $message = "Employee Added Successfully!";
    } else {
        $message = "Name cannot be empty!";
    }
}

if (isset($_POST['search'])) {

    $searchName= trim($_POST['search_name']);

    $stmt = $conn->prepare("SELECT * FROM  employees WHERE name = ?");
    $stmt->execute([$searchName]);

    if ($stmt->rowCount() > 0) {
        $message = "Employee Found!";
    } else {
        $message = "Employee Not Found!";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee System</title>
</head>
<body>
    
<h2>Add Employee</h2>
<form action="" method="post">
    Name: <input type="text" name="employee_name" required>
    <button type="submit" name="add">Add</button>
</form>

<hr>
<h2>Search Employee</h2>
<form action="" method="post">
    Name: <input type="text" name="search_name" required>
    <button type="submit" name="search">Search</button>
</form>

<hr>

<h3><?php echo $message; ?></h3>

<hr>
<?php 
$stmt = $conn->query("SELECT * FROM employees");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . " - " . $row['name'] . "<br>";
}

?>


</body>
</html>