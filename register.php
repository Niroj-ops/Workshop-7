<?php
include "db.php";

if (isset($_POST['register'])) {

    $student_id = $_POST['student_id'];
    $full_name  = $_POST['full_name'];
    $password   = $_POST['password'];

    // Check if student_id already exists
    $check = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $check->bind_param("s", $student_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "Student ID already registered";
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $conn->prepare(
        "INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)"
    );

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $student_id, $full_name, $password_hash);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit;
    } else {
        die("Registration failed: " . $stmt->error);
    }
}
?>

<form method="post">
    <h2>Register</h2>

    Student ID:
    <input type="text" name="student_id" required><br><br>

    Full Name:
    <input type="text" name="full_name" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>
