<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo ($theme == "dark") ? "black" : "white"; ?>;
            color: <?php echo ($theme == "dark") ? "white" : "black"; ?>;
        }
    </style>
</head>
<body>

<h2>Welcome to Student Dashboard</h2>

<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>

</body>
</html>
