<?php
// Database configuration
$servername = "localhost"; // Your database server (usually localhost)
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "categories"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set the character set to UTF-8
$conn->set_charset("utf8");

?>