<?php
session_start();
// include '../database/db_connection.php';
//Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "agrohelp";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // File upload handling
    $image = file_get_contents($_FILES['image']['tmp_name']);
    $image = base64_encode($image);

    // Sanitize input
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $user_id=$_POST['user_id'];
    // Insert post into database
    $sql = "INSERT INTO posts (title, description, image,userid) VALUES ('$title', '$description', '$image','$user_id')";
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";

        // Get the ID of the newly inserted post
        $post_id = $conn->insert_id;

        // Handle solutions
        // if (!empty($_POST['solution'])) {
        //     $solution = $conn->real_escape_string($_POST['solution']);

        //     // Insert solution into database
        //     $solution_sql = "INSERT INTO solutions (post_id, solution) VALUES ('$post_id', '$solution')";
        //     if ($conn->query($solution_sql) === TRUE) {
        //         echo "Solution added successfully";
        //     } else {
        //         echo "Error adding solution: " . $conn->error;
        //     }
        // }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>