<?php
// Database connection settings
$servername = "localhost";   // default for XAMPP
$username   = "root";        // default XAMPP MySQL user
$password   = "";            // default password (empty)
$database   = "simple_crud"; // database name

// Create MySQLi connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die(" Database connection failed: " . $conn->connect_error);
}
?>
