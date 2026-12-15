
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "student_db";

// Create database connection
$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
