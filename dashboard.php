<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            height: 100vh;
        }
        .dashboard {
            text-align: center;
        }
        .dashboard h2 {
            margin-bottom: 15px;
        }
        .dashboard a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: red;
            color: white;
            border-radius: 5px;
        }
        .dashboard a:hover {
            background: darkred;
        }
    </style>
</head>
<body>

<div class="container dashboard">
    <h2>Welcome, <?php echo $_SESSION['username']; ?> 🎉</h2>
    <p>You are successfully logged in.</p>

    <a href="logout.php">Logout</a>
</div>

</body>
</html>
