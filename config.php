<?php
$host = "localhost";  // Server name
$user = "root";       // MySQL username (default for XAMPP)
$pass = "";           // MySQL password (default is empty in XAMPP)
$db   = "airport_luggage"; // Your database name

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
