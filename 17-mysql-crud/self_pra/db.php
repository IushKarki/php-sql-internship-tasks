<?php

try {
    
    //CONNECTIONG TO MYSQL SERVER

    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //CREATING DATABASE

    $conn->exec("CREATE DATABASE IF NOT EXISTS pracdb");

    //CONNECTIONG TO DATABASE
    $conn = new PDO("mysql:host=localhost;dbname=pracdb", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //CREATING TABLE
    $conn->exec("CREATE TABLE IF NOT EXISTS users(
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL
    )");

    echo "Database and table ready.<br>";
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());

}

?>