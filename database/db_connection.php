<?php
$servername = "localhost"; // Change if necessary
$username = "root"; // Change to your MySQL username
$password = ""; // Change to your MySQL password
$database = "agrohelp";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it does not exist
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql_create_db) === TRUE) {
    //echo "Database created successfully<br>";
} else {
    //echo "Error creating database: " . $conn->error;
}

// Select the database
$conn->select_db($database);

// Create table if it does not exist
$sql_create_table = "CREATE TABLE IF NOT EXISTS `users` (
    `user_id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(20) UNIQUE NOT NULL,
    `name` VARCHAR(30) NOT NULL,
    `mobile_no` BIGINT(10) UNIQUE NOT NULL,
    `user_type` VARCHAR(20) NOT NULL,
    `password` VARCHAR(15) NOT NULL
);";
if ($conn->query($sql_create_table) === TRUE) {
    //echo "Table users created successfully<br>";
} else {
    //echo "Error creating table: " . $conn->error;
}
?>