<?php
$host = "localhost";
$user = "np03cy4s250018";
$pass = "fhmkclqK6G";
$dbname = "np03cy4s250018";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
