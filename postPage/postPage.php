<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Upload</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="container">
        <h1>Upload a Post</h1>
        <form id="postForm" enctype="multipart/form-data" action="upload.php" method="post">
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required><br>
            <input type="text" id="title" name="user_id" value="<?php echo $_SESSION['user_id'] ?>"><br>

            <label for="description">Description:</label>
            <textarea id="description" name="description" required></textarea><br>

            <label for="image">Image:</label>
            <input type="file" id="image" name="image" accept="image/*" required><br>

            <button type="submit">Submit</button>
        </form>

        <!-- <h2>Posts</h2> -->
        <div id="posts">
            <?php //include 'fetchPosts.php'; ?>
        </div>
    </div>
</body>

</html>