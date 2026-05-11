<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: logout.php");
    exit;
}

$totalUsers = 50;
$totalOrders = 20;
$pendingOrgers = 10;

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
    
    <div class="nav">
        Welcome, <?= $_SESSION['username'] ?> |
         <a href="logout.php" style="color:white;">Logout</a>
    </div>

    <h2>Dashboard</h2>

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
        <p><?= $pendingOrgers ?></p>
    </div>

</body>
</html>