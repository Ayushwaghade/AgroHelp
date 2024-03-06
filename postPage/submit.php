<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
</head>

<body>
    <h2>Give Your Own Solution</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="post_id">Post ID:</label>
        <input type="text" id="post_id" name="post_id" required /><br /><br />

        <label for="user_id">User ID:</label>
        <input type="text" id="user_id" name="user_id" required /><br /><br />

        <label for="solution">Solution:</label><br />
        <textarea id="solution" name="solution" required></textarea><br /><br />

        <button type="submit">Submit Solution</button>
    </form>
</body>

</html>