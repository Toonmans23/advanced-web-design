<?php
// Connection String — edit these values to match your setup
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // XAMPP default
define('DB_PASS', '');           // XAMPP default is empty
define('DB_NAME', 'student_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
// Connection successful — $conn is now available wherever this file is included
?>