<?php
include '../database/db_connection.php';

// Check if post ID and username are provided in the URL
if (isset($_GET['post_id']) && isset($_GET['username'])) {
    $post_id = $_GET['post_id'];
    $username = $_GET['username'];

    // Query the database for solutions related to the post and join with users table to get username and profile picture
    $sql = "SELECT solutions.*, users.username AS user_username, users.profile_pic AS profile_pic
            FROM solutions
            LEFT JOIN users ON solutions.user_id = users.user_id
            WHERE solutions.post_id = $post_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Display solution details including usernames and profile pictures
            echo '<div class="solution">';
            echo '<img src="data:image/jpeg;base64,' . $row['profile_pic'] . '" alt="Profile Picture">';
            echo '<p>Solution by: ' . $_GET['username'] . '</p>';
            echo '<p>' . $row['solution'] . '</p>';
            echo '</div>';
        }
    } else {
        echo 'No solutions found for this post.';
    }
} else {
    echo 'Error: Post ID or username not provided in the URL.';
}

$conn->close();
?>