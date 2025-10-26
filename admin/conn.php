<?php
// Database configuration
$host = "localhost";      // Usually localhost
$username = "root";       // Your DB username
$password = "";           
$database = "pet_rescue"; 

// Create connection
$mysqli = new mysqli($host, $username, $password, $database);

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Optional: Set charset
$mysqli->set_charset("utf8");
?>
