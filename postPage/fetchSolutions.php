<?php
include '../database/db_connection.php';

// Check if post ID is provided in the URL
if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];

    // Query the database for solutions related to the post
    $sql = "SELECT * FROM solutions WHERE post_id = $post_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Display solution details
            echo '<div class="solution">';
            echo '<p>' . $row['solution'] . '</p>';
            echo '</div>';
        }
    } else {
        echo 'No solutions found for this post.';
    }
} else {
    echo 'Error: Post ID not provided in the URL.';
}

$conn->close();
?>