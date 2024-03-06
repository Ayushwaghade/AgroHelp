<?php
session_start();
include './database/db_connection.php';

$sql = "SELECT posts.*, solutions.solution, users.username, users.profile_pic
        FROM posts
        LEFT JOIN solutions ON posts.id = solutions.post_id
        LEFT JOIN users ON posts.userid = users.user_id
        ORDER BY RAND()";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="Problem">
                            <a href="./postPage/getPost.php?username=' . $row['username'] . '&post_id=' . $row['id'] . '">
<img class="postPic" style="border-radius: 5%" src="data:image/jpeg;base64,' . $row['image'] . '" alt="' . $row['title'] . '"
    width="350" height="200" />
</a>
<div class="Que_ans">
    <div class="site-identity">';
        if (!empty($row['profile_pic'])) {
            echo '<a href="/"><img style="width:170%;height:100%;border-radius: 100%;padding-top:15%"
                src="data:image/jpeg;base64,' . $row['profile_pic'] . '" /></a>';
        } else {
            echo '<a href="/"><img style="width:170%;height:100%;border-radius: 100%;padding-top:15%"
                src="https://img.freepik.com/free-vector/man-farmer-work-corn-field-maize-meadow-crop_107791-15081.jpg" /></a>';
        }
        echo '<h3>' . $row['username'] . '</h3>
    </div>

    <h3>Problem</h3>
    <p>' . $row['title'] . '</p>
    <h3>Description</h3>
    <p>
        ' . $row['description'] . '
    </p>
    <div class="vote">
        <button><i class="fa fa-thumbs-up"></i>Vote</button>
    </div>
</div>
</div>';
    }
} else {
    echo 'No posts found.';
}

$conn->close();
?>