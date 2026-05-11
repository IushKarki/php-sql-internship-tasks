<?php

try {
    //connecting to mysql
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // //creating database
    $conn->exec("CREATE DATABASE IF NOT EXISTS student_mar");

    //connecting to database
    $conn = new PDO("mysql:host=localhost;dbname=student_mar", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //creating table for students
    $conn->exec("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        subject1 INT,
        subject2 INT,
        subject3 INT,
        subject4 INT,
        subject5 INT
    )");



    echo "Database and table ready!.";

} catch(PDOException $e) {  
    die("Error: " . $e->getMessage());
}



?>