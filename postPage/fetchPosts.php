<?php
include '../database/db_connection.php';
// Database connection
// $servername = "localhost";
// $username = "root";
// $password = "";
// $database = "your_database_name";
// $conn = new mysqli($servername, $username, $password, $database);
// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// Fetch all posts and their solutions from the database
$sql = "SELECT posts.*, solutions.solution 
        FROM posts 
        LEFT JOIN solutions ON posts.id = solutions.post_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="post">';
        echo '<h3>' . $row['title'] . '</h3>';
        echo '<p>' . $row['description'] . '</p>';
        echo '<img src="data:image/jpeg;base64,' . $row['image'] . '" alt="' . $row['title'] . '">';
        // if (!empty($row['solution'])) {
        //     echo '<p>Solution: ' . $row['solution'] . '</p>';
        // }
        
        $sql = "SELECT * FROM solutions WHERE post_id = $row[id]";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            echo '<form action="submitSolution.php" method="post">';
        while ($row = $result->fetch_assoc()) {
            // Display solution details
            echo '<div class="solution">';
            echo '<p>' . $row['solution'] . '</p>';
            echo '</div>';
           echo '<input type="hidden" name="post_id" value="' . $row['post_id'] . '">';
           echo '<input type="hidden" name="user_id" value="' . $row['user_id'] . '">';
        }
    
    } else {
        echo 'No solutions found for this post.';
    }
        echo '<label for="solution">Your Solution:</label><br>';
        echo '<textarea id="solution" name="solution" required></textarea><br>';
        echo '<button type="submit">Submit Solution</button>';
        echo '</form>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo 'No posts found.';
}

$conn->close();
?>