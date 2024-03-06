<?php
session_start();
include './database/db_connection.php';
// include '../bootstrap.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $_SESSION['username']=$username;
    // echo "SESSION VARIABLE".$_SESSION['username'];
    // Prepare SQL statement to select user by username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);

    // Execute query
    $stmt->execute();

    // Get result
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verify password
        if ($password== $row['password']) {
            
            $_COOKIE['username'] = $username;
            echo $_COOKIE['username'];
            $_SESSION['user_id']=$row['user_id'];
            $_SESSION['type']=$row['user_type'];
            header("Location: ./homepage.php");
            exit(); // Stop further execution after redirection
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }

    // Close statement
    $stmt->close();
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <!-- <link href="./css/login.css" rel="stylesheet" /> -->
</head>

<body>
    <div class="login1 container">

        <h2>Login</h2>
        <form method="post" class="card p-4 mx-5" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            Username: <input type="text" class="form-control" name="username" required><br>
            Password: <input type="password" class="form-control" name="password" required><br>
            <?php if (isset($error)) : ?>
            <div class="error alert alert-danger"><?php echo $error; ?></div>
            <?php else: ?>
            <div class="error alert alert-success"><?php echo "Login successful";?></div>
            <?php endif; ?>
            <input class="btn btn-success" type="submit" value="Login">
        </form>
    </div>
</body>

</html>