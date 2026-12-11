<?php

$conn = new mysqli("localhost", "root", "", "souq_heritage");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>