<?php
// Database connection settings
$servername = "localhost";   // usually localhost
$username   = "root";        // your MySQL username
$password   = "";            // your MySQL password (empty by default in XAMPP/MAMP)
$database   = "register.db";    // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
