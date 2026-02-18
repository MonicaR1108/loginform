<?php
session_start();
include("config.php");

$message = "";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);
    $cpass = trim($_POST['confirm_password']);

    if (empty($username) || empty($email) || empty($pass) || empty($cpass)) {
        $message = "<div class='error'>All fields are required!</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<div class='error'>Invalid email format!</div>";
    } elseif ($pass !== $cpass) {
        $message = "<div class='error'>Passwords do not match!</div>";
    } else {
        // Check if email already exists
        $check_email = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($result) > 0) {
            $message = "<div class='error'>Email already exists! Try another.</div>";
        } else {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (username, email, password) 
                      VALUES ('$username', '$email', '$hashed_password')";

            if (mysqli_query($conn, $query)) {
                $message = "<div class='success'>Registration successful! <a href='login.php'>Login now</a></div>";
            } else {
                $message = "<div class='error'>Something went wrong. Try again.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <?php echo $message; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter Username">
        <input type="email" name="email" placeholder="Enter Email">
        <input type="password" name="password" placeholder="Enter Password">
        <input type="password" name="confirm_password" placeholder="Confirm Password">
        <button type="submit" name="register">Register</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        Already have an account? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
