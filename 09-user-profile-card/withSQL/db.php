<?php 

try {
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn->exec("CREATE DATABASE IF NOT EXISTS profil_card");

    $conn = new PDO("mysql:host=localhost;dbname=profil_card", "root" ,"");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    $conn->exec("CREATE TABLE IF NOT EXISTS users(
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100),
        role VARCHAR(50)
    
    )");

    echo "connected database";


} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}


?>