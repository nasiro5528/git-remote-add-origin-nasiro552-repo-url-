<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "radius";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize message variables
$message = '';
$message_type = '';

// Directory for uploads
$uploadDir = "uploads/";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = "Invalid CSRF token.";
        $message_type = 'error';
    } else {
        // Retrieve and sanitize input
        $full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_STRING);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
        $password = $_POST['password']; // Password will be hashed, so no sanitization
        $gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_NUMBER_INT);
        $age = filter_input(INPUT_POST, 'age', FILTER_SANITIZE_NUMBER_INT);
        $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_NUMBER_INT);
        $family_members = filter_input(INPUT_POST, 'family_members', FILTER_SANITIZE_NUMBER_INT);
        $birth_date = filter_input(INPUT_POST, 'birth_date', FILTER_SANITIZE_STRING);
        $current_address = filter_input(INPUT_POST, 'current_address', FILTER_SANITIZE_STRING);

        // Map gender from form values (1, 2) to database values ('M', 'F')
        $gender_db = null;
        if ($gender == 1) {
            $gender_db = 'M';
        } elseif ($gender == 2) {
            $gender_db = 'F';
        }

        // Validate inputs
        if (empty($full_name) || empty($phone) || empty($password) || empty($gender) || 
            empty($age) || empty($role) || empty($family_members) || empty($birth_date) || 
            empty($current_address)) {
            $message = "All fields are required.";
            $message_type = 'error';
        } elseif (str_word_count($full_name) < 3) {
            $message = "Full name must contain at least three words.";
            $message_type = 'error';
        } elseif (!preg_match("/^\+?[0-9]{10,15}$/", $phone)) {
            $message = "Invalid phone number format.";
            $message_type = 'error';
        } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{6,15}$/", $password)) {
            $message = "Password must be 6-15 characters long and include at least one lowercase letter, one uppercase letter, and one number.";
            $message_type = 'error';
        } elseif (!in_array($gender, [1, 2])) {
            $message = "Invalid gender selected.";
            $message_type = 'error';
        } elseif (!in_array($role, [1, 2, 3, 4, 5])) {
            $message = "Invalid role selected.";
            $message_type = 'error';
        } elseif ($age < 1 || $age > 120) {
            $message = "Age must be between 1 and 120.";
            $message_type = 'error';
        } elseif ($family_members < 1) {
            $message = "Family members must be at least 1.";
            $message_type = 'error';
        } elseif (!preg_match("/Hermeta/i", $current_address)) {
            $message = "Current address must contain 'Hermeta'.";
            $message_type = 'error';
        } elseif (strtotime($birth_date) > strtotime('-' . $age . ' years')) {
            $message = "Birth date must match the age provided.";
            $message_type = 'error';
        } else {
            // Handle file upload
            $file_path = '';
            if (isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] == UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['file_upload']['tmp_name'];
                $file_name = basename($_FILES['file_upload']['name']);
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_types = ['pdf', 'jpg', 'jpeg', 'png'];

                if (!in_array($file_ext, $allowed_types)) {
                    $message = "Invalid file type. Only PDF, JPG, JPEG, and PNG are allowed.";
                    $message_type = 'error';
                } elseif ($_FILES['file_upload']['size'] > 5 * 1024 * 1024) { // 5MB limit
                    $message = "File size exceeds 5MB limit.";
                    $message_type = 'error';
                } else {
                    $new_file_name = uniqid() . '.' . $file_ext;
                    $file_path = $uploadDir . $new_file_name;
                    if (!move_uploaded_file($file_tmp, $file_path)) {
                        $message = "Failed to upload file.";
                        $message_type = 'error';
                    }
                }
            } else {
                $message = "File upload is required.";
                $message_type = 'error';
            }

            // Proceed if no errors
            if (empty($message)) {
                // Check phone uniqueness
                $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE phone = ?");
                $stmt->bind_param("s", $phone);
                $stmt->execute();
                $stmt->bind_result($count);
                $stmt->fetch();
                $stmt->close();

                if ($count > 0) {
                    $message = "Phone number already exists.";
                    $message_type = 'error';
                } else {
                    // Insert user with mapped gender value
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("INSERT INTO users (full_name, phone, password, gender, age, role, family_members, birth_date, current_address, upload_file) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssiiisss", $full_name, $phone, $hashed_password, $gender_db, $age, $role, $family_members, $birth_date, $current_address, $file_path);

                    if ($stmt->execute()) {
                        $message = "Registration successful!";
                        $message_type = 'success';
                    } else {
                        $message = "Error during registration: " . $stmt->error;
                        $message_type = 'error';
                    }
                    $stmt->close();
                }
            }
        }
    }

    // Store message in session
    $_SESSION['message'] = [
        'text' => $message,
        'type' => $message_type
    ];

    // Redirect
    header("Location: register.php");
    exit();
}

$conn->close();
?>