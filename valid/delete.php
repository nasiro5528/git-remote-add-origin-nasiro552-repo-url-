<?php
// Database connection code
$host = 'localhost';
$dbname = 'radius';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the SQL statement
    $stmt = $conn->prepare("DELETE FROM account WHERE id = ?");
    $stmt->bind_param("i", $id); // Bind the parameter

    // Execute the statement
    if ($stmt->execute()) {
        echo "Account deleted successfully.";
    } else {
        echo "Error deleting account: " . $stmt->error;
    }

    $stmt->close(); // Close the statement
} else {
    echo "No ID provided.";
}

// Close the connection
$conn->close();
?>
<meta http-equiv="refresh" content="2; url=manage_users.php">
<a href="manage_users.php">Back to Account List</a>