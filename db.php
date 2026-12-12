<?php
<<<<<<< HEAD
// db.php - connects PHP to the MySQL database.
// Every other PHP file includes this one with: require "db.php";
// Default XAMPP settings: server = localhost, user = root, password = (empty)
$conn = new mysqli("localhost", "root", "", "souq_heritage");

// If the connection fails, stop and show the reason
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Make sure Arabic and English letters are stored correctly
$conn->set_charset("utf8mb4");
?>
=======

$conn = new mysqli("localhost", "root", "", "souq_heritage");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
>>>>>>> 859300746a3a556537e9e66072a04235988f7a43
