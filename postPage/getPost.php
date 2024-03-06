<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fetched Post</title>
</head>

<body>
    <?php
    include '../database/db_connection.php';
    // Check if both post_id and username are provided in the GET request
    if (isset($_GET['post_id']) && isset($_GET['username'])) {
        // Sanitize input to prevent SQL injection
        $post_id = $conn->real_escape_string($_GET['post_id']);
        $username = $conn->real_escape_string($_GET['username']);

        // Query to fetch the whole post including the image and profile picture based on post_id and username
        $sql = "SELECT posts.*, users.username, users.profile_pic
                FROM posts
                LEFT JOIN users ON posts.userid = users.user_id
                WHERE posts.id = '$post_id' AND users.username = '$username'";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Output data of each row
            while ($row = $result->fetch_assoc()) {
                // Output the whole post including the image
                echo '<div class="post-container">';
                echo "<h2>" . $row["title"] . "</h2>";
                echo "<p>" . $row["description"] . "</p>";
                // Output the image
                echo '<img src="data:image/jpeg;base64,' . $row['image'] . '" />';
                // Output the username
                echo "<p>Posted by: " . $row["username"] . "</p>";
                // Output the profile picture
                echo '<img src="data:image/jpeg;base64,' . $row['profile_pic'] . '" />';
                // Output any other post details you want to display
                echo '</div>';
            }
        } else {
            echo "No post found with the provided post id and username.";
        }

        // Close database connection
        $conn->close();
    } else {
        echo "Post id and username not provided in the GET request.";
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Give Your Own Solution</title>
        <link rel="stylesheet" href="post.css">
    </head>

    <body>
        <h2>Give Your Own Solution</h2>
        <form action="./submitSolution.php" method="post">

            <input type="text" id="post_id" name="post_id" value="<?php echo $post_id ?>" hidden />

            <input type="text" id="user_id" name="user_id" value="<?php echo $_SESSION['user_id'] ?>" hidden /><br />

            <textarea id="solution" name="solution" required></textarea><br />

            <button type="submit">Submit Solution</button>
        </form>
        <?php include './fetchSolutions.php' ?>
    </body>

    </html>
</body>

</html>