<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
$mysqli = new mysqli("localhost", "username", "password", "radius");

if ($mysqli->connect_error) {
    echo json_encode(['success' => false, 'error' => $mysqli->connect_error]);
    exit();
}

// Fetch user data to backup (replace with actual user ID handling)
$query = "SELECT * FROM users"; // Adjust as needed
$result = $mysqli->query($query);
$users = $result->fetch_all(MYSQLI_ASSOC);

if ($users) {
    $backupFile = 'backups/backup_' . time() . '.json';
    file_put_contents($backupFile, json_encode($users));

    echo json_encode(['success' => true, 'filename' => basename($backupFile)]);
} else {
    echo json_encode(['success' => false, 'error' => 'No user found']);
}

$mysqli->close();
