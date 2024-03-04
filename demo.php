<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "demo_db";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error;
}

// Select the database
$conn->select_db($database);

// Create table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS images (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image_data LONGTEXT
)";
if ($conn->query($sql) === TRUE) {
    echo "Table created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error;
}

// Check if form is submitted
if (isset($_POST['submit'])) {
    // File upload handling
    $image = file_get_contents($_FILES['image']['tmp_name']);
    $image = base64_encode($image);

    // Insert image into database
    $sql = "INSERT INTO images (image_data) VALUES ('$image')";
    if ($conn->query($sql) === TRUE) {
        echo "Image uploaded successfully.<br>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch and display images
$sql = "SELECT * FROM images";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<img src="data:image/jpeg;base64,' . $row['image_data'] . '" alt="Uploaded Image"><br>';
    }
} else {
    echo "0 results";
}

// Close connection
$conn->close();
?>