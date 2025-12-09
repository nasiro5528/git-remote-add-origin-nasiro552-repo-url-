<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "radius") or die("Connection error: " . mysqli_connect_error());

// User details
$username = 'admin';
$password = 'admin'; // Plain password
$hashed_password = password_hash($password, PASSWORD_DEFAULT); // Hash the password

// SQL to insert user
$sql = "INSERT INTO account (username, password, status) VALUES ('$username', '$hashed_password', 1)";

if ($conn->query($sql) === TRUE) {
    echo "User 'nasir' with username 'admin' created successfully.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
