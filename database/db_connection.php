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
    `user_id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(20) UNIQUE NOT NULL,
    `name` VARCHAR(30) NOT NULL,
    `mobile_no` BIGINT(10) UNIQUE NOT NULL,
    `user_type` VARCHAR(20) NOT NULL,
    `password` VARCHAR(15) NOT NULL,
    `user_score` INT DEFAULT 0 -- Add user_score field
)";
if ($conn->query($sql_create_table) === TRUE) {
    //echo "Table users created successfully<br>";
} else {
    //echo "Error creating table: " . $conn->error;
}

$sql_create_posts_table = "CREATE TABLE IF NOT EXISTS posts (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image MEDIUMTEXT,
    userid INT UNSIGNED,
    FOREIGN KEY (userid) REFERENCES users(user_id)
);";
if ($conn->query($sql_create_posts_table) === TRUE) {
    echo "Posts table created successfully<br>";
} else {
    echo "Error creating posts table: " . $conn->error;
}

// Create solutions table if it doesn't exist
$sql_create_solutions_table = "CREATE TABLE IF NOT EXISTS solutions (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT(6) UNSIGNED,
    solution TEXT NOT NULL,
    votes INT DEFAULT 0,
    user_id INT(6) UNSIGNED,
    FOREIGN KEY (post_id) REFERENCES posts(id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
)";
if ($conn->query($sql_create_solutions_table) === TRUE) {
    echo "Solutions table created successfully<br>";
} else {
    echo "Error creating solutions table: " . $conn->error;
}
?>