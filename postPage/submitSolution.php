<?php
include '../database/db_connection.php';
session_start();
// Get data from the form
// Check if the form is submitted
// Assuming $conn is your database connection object
// Get data from the request
$post_id = $_POST['post_id'];
$user_id = $_SESSION['user_id'];

// Check if the user is the creator of the post
$sql_check_creator = "SELECT * FROM posts WHERE id = $post_id AND userid = $user_id";
$result_check_creator = $conn->query($sql_check_creator);

// Check if the query executed successfully
if ($result_check_creator) {
    if ($result_check_creator->num_rows > 0) {
        // User is the creator of the post, display error message
        echo "Error: You cannot provide a solution to your own post.";
    } else {
        // User is not the creator, proceed with submitting the solution
        // Insert the solution into the solutions table
        $solution = $_POST['solution'];
        $sql_insert_solution = "INSERT INTO solutions (post_id, solution, user_id) VALUES ($post_id, '$solution', $user_id)";
        if ($conn->query($sql_insert_solution) === TRUE) {
            echo "Solution submitted successfully.";
        } else {
            echo "Error: " . $conn->error;
        }
    }
} else {
    // Error executing the query
    echo "Error: " . $conn->error;
}


$conn->close();
?>