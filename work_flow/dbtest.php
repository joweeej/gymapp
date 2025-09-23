<?php
$mysqli = new mysqli("localhost", "root", "yourpassword", "testdb");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MariaDB: " . $mysqli->connect_error;
    exit();
}
echo "Connected successfully to MariaDB!";
?>
