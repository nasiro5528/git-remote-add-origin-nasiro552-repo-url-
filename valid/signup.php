<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection settings
$host = 'localhost';
$dbname = 'radius'; // Database name
$username = 'root';  // Database username
$password = '';      // Database password

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize a variable for messages
$message = "";
$message_type = ""; // To track message type (error or success)
$form_submitted = false; // Track if the form has been submitted

// Prepare and bind
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_submitted = true; // Set form submitted to true
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash the password
    $role = $_POST['role'];
    $age = $_POST['age'];

    // Validation checks
    if (str_word_count($full_name) < 3) {
        $message = "Full name must contain at least 3 words.";
        $message_type = "error";
    } elseif ($age <= 18) {
        $message = "You must be older than 18 years.";
        $message_type = "error";
    } elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,10}$/', $username)) {
        $message = "Username must be 6-10 characters long and contain at least one letter and one number.";
        $message_type = "error";
    } elseif ($role === 'admin') {
        // Check if an admin already exists
        $admin_check_stmt = $conn->prepare("SELECT COUNT(*) FROM account WHERE role = 'admin'");
        $admin_check_stmt->execute();
        $admin_check_stmt->bind_result($admin_count);
        $admin_check_stmt->fetch();
        $admin_check_stmt->close();

        if ($admin_count > 0) {
            $message = "Only one admin allowed for register.";
            $message_type = "error";
        } else {
            // Prepare SQL statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO account (full_name, username, email, password, role, age) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $full_name, $username, $email, $password, $role, $age);

            // Execute the statement
            if ($stmt->execute()) {
                $message = "Registration successful!";
                $message_type = "success";
            } else {
                $message = "Error: " . $stmt->error;
                $message_type = "error";
            }

            // Close the statement
            $stmt->close();
        }
    } else {
        // Prepare SQL statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO account (full_name, username, email, password, role, age) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $full_name, $username, $email, $password, $role, $age);

        // Execute the statement
        if ($stmt->execute()) {
            $message = "Registration successful!";
            $message_type = "success";
        } else {
            $message = "Error: " . $stmt->error;
            $message_type = "error";
        }

        // Close the statement
        $stmt->close();
    }
}

// Close the connection
$conn->close();
?>

<!-- HTML to display the message -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background-image: url('./today\ ima.avif');
            font-family: Arial, sans-serif;
            background-color: black;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            border:groove;
            width: 85%;
            max-width: 400px;
            background: rgb(0, 2, 14);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: white;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: rgb(248, 244, 244);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid rgb(25, 25, 26);
            border-radius: 4px;
            background-color: #D1C4E9;
        }

        input[type="submit"] {
            background-color: #5E35B1;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 4px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #512DA8;
        }

        .message {
            text-align: center;
            margin-top: 20px;
            display: none;
            /* Keep hidden by default */
        }

        .error {
            color: red;
            /* Red for error messages */
        }

        .success {
            color: green;
            /* Green for success messages */
        }
    </style>
    <script>
        function showMessage() {
            const formSubmitted = <?php echo json_encode($form_submitted); ?>;
            const message = "<?php echo addslashes($message); ?>";
            const messageType = "<?php echo $message_type; ?>";

            if (formSubmitted && message) {
                const messageDiv = document.getElementById("message");
                messageDiv.innerText = message;
                messageDiv.className = "message " + (messageType === "error" ? "error" : "success");
                messageDiv.style.display = "block"; // Show the message
            }
        }
    </script>
</head>

<body onload="showMessage()">
    <div class="container">
        <h2>Staff Registration</h2>
        <form action="" method="POST">
            <label for="full_name">Full Name:</label>
            <input type="text" name="full_name" id="full_name" required>
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="staff">Staff</option>
                <option value="admin">Admin</option>
            </select>
            <label for="age">Age:</label>
            <input type="number" name="age" id="age" required min="0">
            <input type="submit" value="Register">
        </form>

        <!-- Display the message -->
        <div id="message" class="message" style="display: none;"></div>
    </div>
</body>

</html>