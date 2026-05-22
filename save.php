<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name   = trim($conn->real_escape_string($_POST['full_name']));
    $email  = trim($conn->real_escape_string($_POST['email']));
    $course = trim($conn->real_escape_string($_POST['course']));

    // Insert into database
    $sql = "INSERT INTO students (full_name, email, course) VALUES ('$name', '$email', '$course')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "✅ $name registered successfully!";
    } else {
        $_SESSION['msg'] = "❌ Error: " . $conn->error;
    }
}

$conn->close();
header("Location: register.php");
exit;
?>