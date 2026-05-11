<?php
session_start();

// user must be loged in
if(!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// data
$totalUsers = 20;
$totalOrders = 50;
$pendingOrders = 8;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <style>
        body {
            font-family: Arial;
        }
        .nav {
            background: #333;
            padding: 10px;
            color: white;

           
        }
        .card {
            display: inline-block;
            width: 150px;
            padding: 10px;
            margin: 10px;
            background: #f4f4f4;
            text-align: center;
            border-radius: 5px;
        }
        
    </style>

</head>
<body>
    <!-- nav -->
    <div class="nav">
        Welcome, <?= $_SESSION['username'] ?> |
        <a href="logout.php" style="color:white;">Logout</a>
    </div>

    <h2>Dashboard</h2>

    <!-- Dashboard cards -->
    <div class="card">
        <h3>Total Users</h3>
        <p><?= $totalUsers ?></p>
    </div>

    <div class="card">
        <h3>Total Orders</h3>
        <p><?= $totalOrders ?></p>
    </div>

    <div class="card">
        <h3>Pending Orders</h3>
        <p><?= $pendingOrders ?></p>
    </div>


</body>
</html>