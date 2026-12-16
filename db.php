<?php

// Load local database configuration
require_once "config.local.php";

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