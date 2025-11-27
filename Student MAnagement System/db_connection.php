<?php
// Database connection configuration
$host = "localhost";       // Database host (usually localhost)
$username = "root";        // Database username
$password = "";            // Database password
$database = "student1";  // Database name

// Establish the connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Set the character set to UTF-8 for better encoding support
mysqli_set_charset($conn, "utf8");
?>
