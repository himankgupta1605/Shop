<?php
$db_host = 'localhost';  // Use 'localhost' or the database server provided by your hosting.
$db_user = 'root';
$db_pass = '';
$db_name = 'test3';

// Create a connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
