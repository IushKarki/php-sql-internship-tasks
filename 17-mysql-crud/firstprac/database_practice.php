<?php 



////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////  using mysqli



// $conn = new mysqli("localhost", "root", "");

// if ($conn->connect_error) {
//     die("Connection failde: " . $conn->connect_error);
// }


// $sql = "CREATE DATABASE IF NOT EXISTS sadf_db";


// if ($conn->query($sql) === TRUE) {
//     echo "Database is ready!";
// } else {
//     echo "Error: " . $conn->error;
// }



// $conn->close();


///////////////////////////////////////////////////////////////////////////////////////////////
//////////////////////              using PDO


// try {
//     $conn = new PDO("mysql:host=localhost","root","");

//     $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

//     $sql = "CREATE DATABASE IF NOT EXISTS testonly";
//     $conn->exec($sql);

//     echo "Database created successfully (PDO)";
// }
// catch (PDOException $e) {
//     echo "Error: " . $e->getMessage();
// }

// $conn = null;


///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
//////////////                  PHP Database Operations
// Connect database
// Insert data from form
// Fetch data and show in HTML table
// Update record
// Delete record
///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////////////////////


// connect to mysql server 

try {
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// creating database
    $conn->exec("CREATE DATABASE IF NOT EXISTS test_db");

// connect to database
    $conn = new PDO("mysql:host=localhost;dbname=test_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// creating table
    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL
    )");


    echo "Database and table ready.<br>";
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}

// // connect to database

// $conn = new PDO("mysql:host=localhost;dbname=test_db", "root", "");
// $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// // creating table using php

// $sql = "CREATE TABLE IF NOT EXISTS users (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(100) NOT NULL,
//     email VARCHAR(100) NOT NULL
// )";

// $conn->exec($sql);

// echo "Table ready.";




?>