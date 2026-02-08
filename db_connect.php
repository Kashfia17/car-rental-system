<?php
// includes/db_connect.php - Must be inside an 'includes' folder

// Database configuration for XAMPP default settings
$servername = "localhost"; 
$username = "root";       // XAMPP default username
$password = "";           // XAMPP default password (empty)
$dbname = "rental"; // The database name you created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If connection fails, stop execution and display error
    die("Connection failed: " . $conn->connect_error);
}

// Set character set
$conn->set_charset("utf8mb4");
?>