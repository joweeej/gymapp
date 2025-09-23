<?php
// Database connection details
$host = "localhost";        // server (localhost if running on your own machine)
$user = "root";             // default user in XAMPP/MAMP is usually root
$pass = "root";                 // default password is empty for root in XAMPP
$dbname = "gym_app";        // the database you created in HeidiSQL

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
