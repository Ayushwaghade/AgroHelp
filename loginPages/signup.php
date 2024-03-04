<?php
include './database/db_connection.php';

$message = "Please enter all the above details properly "; // Initialize an empty message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate user inputs
    $name = $_POST['name'];
    $username = $_POST['username'];
    $mobile = $_POST['mobile'];
    $user_type = $_POST['type'];
    $password = $_POST['password'];

    // Perform validation here...
    // For example, check if the username is unique, validate the format of the mobile number, etc.

    // Insert user data into the database
    $sql = "INSERT INTO users (username, name, mobile_no, user_type, password) VALUES ('$username', '$name', '$mobile', '$user_type', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Set message if registration is successful
        $message = "User registered successfully!";
    } else {
        $message = "Please enter correct details " ;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../css/signup.css">
</head>

<body>
    <div class="signup container">

        <h2>Sign Up</h2>
        <?php if (!empty($message)) : ?>
        <div class="message"><?php 
            // echo $message; 
            ?></div>
        <?php endif; ?>
        <form method="post" class="container card p-3 mx-2"
            action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label for="name">Full Name:</label>
            <input type="text" class="form-control" id="name" name="name" required><br>

            <label for="username">Username:</label>
            <input type="text" class="form-control" id="username" name="username" required><br>

            <label for="mobile">Mobile No.:</label>
            <input type="text" class="form-control" id="mobile" name="mobile" required><br>
            <div class="radio1">

                <label for="farmer">User Type:</label>
                <input type="radio" id="farmer" name="type" value="farmer" checked>
                <label for="farmer">Farmer</label>
                <input type="radio" id="wholesaler" name="type" value="wholesaler">
                <label for="wholesaler">Wholesaler</label><br>
            </div>
            <label class="mt-3" for="password">Password:</label>
            <input type="password" class="form-control" id="password" name="password" required><br>
            <div class="message alert alert-success"><?php echo $message; ?></div><br>
            <input type="submit" onsubmit="makevisible" class="btn btn-success" value="Sign Up">
        </form>
    </div>
</body>

</html>