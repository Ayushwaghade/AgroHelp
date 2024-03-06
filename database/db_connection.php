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
$sql_create_table = "CREATE TABLE `users` (
    `user_id` int(10) UNSIGNED NOT NULL,
    `username` varchar(20) NOT NULL,
    `name` varchar(30) NOT NULL,
    `mobile_no` bigint(10) NOT NULL,
    `user_type` varchar(20) NOT NULL,
    `password` varchar(15) NOT NULL,
    `user_score` int(11) DEFAULT 0,
    `profile_pic` mediumtext DEFAULT NULL
  )";
if ($conn->query($sql_create_table) === TRUE) {
    //echo "Table users created successfully<br>";
} else {
    //echo "Error creating table: " . $conn->error;
}

$sql_create_posts_table = "CREATE TABLE IF NOT EXISTS `posts` (
    `id` int(6) UNSIGNED NOT NULL,
    `title` varchar(255) NOT NULL,
    `description` text NOT NULL,
    `image` mediumtext DEFAULT NULL,
    `userid` int(10) UNSIGNED DEFAULT NULL
);";
if ($conn->query($sql_create_posts_table) === TRUE) {
    // echo "Posts table created successfully<br>";
} else {
    echo "Error creating posts table: " . $conn->error;
}

// Create solutions table if it doesn't exist
$sql_create_solutions_table = "CREATE TABLE IF NOT EXISTS`solutions` (
    `id` int(6) UNSIGNED NOT NULL,
    `post_id` int(6) UNSIGNED DEFAULT NULL,
    `solution` text NOT NULL,
    `votes` int(11) DEFAULT 0,
    `user_id` int(6) UNSIGNED DEFAULT NULL
  );";
if ($conn->query($sql_create_solutions_table) === TRUE) {
    // echo "Solutions table created successfully<br>";
} else {
    echo "Error creating solutions table: " . $conn->error;
}
?>