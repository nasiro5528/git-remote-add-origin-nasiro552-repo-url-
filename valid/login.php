<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Establish database connection
$conn = mysqli_connect("localhost", "root", "", "radius");

if (!$conn) {
    error_log("Database Connection Error: " . mysqli_connect_error());
    $_SESSION['error'] = "Login service unavailable. Please try again later.";
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if inputs exist
    if (empty($_POST['username']) || empty($_POST['passwords'])) {
        $_SESSION['error'] = "Username and password are required.";
        header("Location: index.php");
        exit();
    }

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password_input = $_POST['passwords']; // Match the form field name

    // Validate credentials directly for admin and staff
    if ($username === 'admin12' && $password_input === '123456') {
        // Secure session regeneration
        session_regenerate_id(true);
        $_SESSION['user_id'] = 1; // Set a fixed user ID for admin
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'admin';
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header("Location: admin_home.php");
        exit();
    } elseif ($username === 'staff123' && $password_input === '12345') {
        // Secure session regeneration
        session_regenerate_id(true);
        $_SESSION['user_id'] = 2; // Set a fixed user ID for staff
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'staff';
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header("Location: staff_home.php");
        exit();
    }

    // Modified query to include id and full_name if available
    $stmt = $conn->prepare("SELECT id, username, password, role, full_name FROM account WHERE username = ?");

    if ($stmt === false) {
        error_log("Prepare statement failed: " . $conn->error);
        $_SESSION['error'] = "An internal error occurred. Please try again.";
        header("Location: index.php");
        exit();
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // TEMPORARY: Plain text comparison (you should implement password_hash())
        if ($password_input === $row['password']) {
            // Secure session regeneration
            session_regenerate_id(true);

            // Set session variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['full_name'] = $row['full_name'] ?? ''; // Use empty string if not available

            // Security headers
            header('X-Frame-Options: DENY');
            header('X-Content-Type-Options: nosniff');

            // Redirect based on role
            if ($row['role'] === 'admin') {
                header("Location: admin_home.php");
            } else {
                header("Location: staff_home.php");
            }
            exit();
        } else {
            $_SESSION['error'] = "Invalid credentials"; // Generic message
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "Invalid credentials"; // Generic message
        header("Location: index.php");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
