<?php
include '../database/db_connection.php';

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
        echo "User registered successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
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
    <h2>Sign Up</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required><br>
        
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br>
        
        <label for="mobile">Mobile No.:</label>
        <input type="text" id="mobile" name="mobile" required><br>
        
        <label for="farmer">User Type:</label>
        <input type="radio" id="farmer" name="type" value="farmer" checked>
        <label for="farmer">Farmer</label>
        <input type="radio" id="wholesaler" name="type" value="wholesaler">
        <label for="wholesaler">Wholesaler</label><br>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>
        
        <input type="submit" value="Sign Up">
    </form>
</body>
</html>
