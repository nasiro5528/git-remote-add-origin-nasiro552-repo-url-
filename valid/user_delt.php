<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "radius";

// Verify file is accessible
if (isset($_GET['id'])) {
    try {
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }

        $id = intval($_GET['id']);
        
        // Confirmation dialog
        if (!isset($_GET['confirm'])) {
            echo '<script>
                if (confirm("Are you sure you want to delete this user?")) {
                    window.location.href = "user_delt.php?id='.$id.'&confirm=1";
                } else {
                    window.history.back();
                }
            </script>';
            exit();
        }

        // Delete operation
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "User deleted successfully";
        } else {
            $_SESSION['error'] = "Error deleting user: " . $stmt->error;
        }
        
        $stmt->close();
        $conn->close();
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Server error: " . $e->getMessage();
    }
}

header("Location: selectusr.php");
exit();
?>