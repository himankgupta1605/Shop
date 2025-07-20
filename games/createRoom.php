<?php
header('Content-Type: application/json');

$hostname = 'your-mysql-host';
$username = 'your-mysql-username';
$password = 'your-mysql-password';
$database = 'cardGame';

$conn = new mysqli($hostname, $username, $password, $database);

if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Connection failed: ' . $conn->connect_error]));
}

$roomId = $_POST['roomId'];

$checkQuery = "SELECT * FROM rooms WHERE roomId = '$roomId'";
$checkResult = $conn->query($checkQuery);

if ($checkResult->num_rows > 0) {
    die(json_encode(['success' => false, 'message' => 'Room ID already exists']));
}

$insertQuery = "INSERT INTO rooms (roomId) VALUES ('$roomId')";
$insertResult = $conn->query($insertQuery);

if ($insertResult === TRUE) {
    die(json_encode(['success' => true, 'message' => 'Room created successfully']));
} else {
    die(json_encode(['success' => false, 'message' => 'Error creating room: ' . $conn->error]));
}

$conn->close();
?>
