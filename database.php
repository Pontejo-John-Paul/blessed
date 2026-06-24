<?php
// database.php
$servername = "localhost";
$username   = "root";   // default XAMPP user
$password   = "";       // default XAMPP password (blank)
$dbname     = "beauty_blessed_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
