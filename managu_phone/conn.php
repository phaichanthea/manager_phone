<?php
// Database configuration
$host = "localhost";       // MySQL host
$user = "root";            // MySQL username
$pass = "";                // MySQL password
$db   = "ecommerce_system"; // Database name

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set charset to utf8mb4 for proper encoding
$conn->set_charset("utf8mb4");
?>
