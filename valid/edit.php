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

    // Fetch the current account details
    $stmt = $conn->prepare("SELECT * FROM account WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $account = $result->fetch_assoc();
    } else {
        echo "Account not found.";
        exit;
    }
    $stmt->close();
} else {
    echo "No ID provided.";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $status = $_POST['status'];
    $role = $_POST['role'];

    // Update the account details
    $stmt = $conn->prepare("UPDATE account SET username = ?, status = ?, role = ? WHERE id = ?");
    $stmt->bind_param("sisi", $username, $status, $role, $id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Account updated successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error updating account: " . $stmt->error . "</div>";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.5/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: #fff;
            font-family: 'Arial', sans-serif;
        }

        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            margin-top: 50px;
            max-width: 600px;

            justify-content: center;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-label {
            font-weight: bold;
            color: #333;
        }

        .btn-primary {

            border: none;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
            transition: background-color 0.3s;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Edit Account</h2>
        <form method="POST" anonymous>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($account['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="1" <?= $account['status'] == 1 ? 'selected' : '' ?>>1</option>
                    <option value="2" <?= $account['status'] == 2 ? 'selected' : '' ?>>2</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <input type="text" class="form-control" id="role" name="role" value="<?= htmlspecialchars($account['role']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Account</button>
            <meta http-equiv="refresh content ='4'" url=manage_users.php>
            <a href="manage_users.php" class="btn btn-secondary mt-3">Back to Account List</a>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.5/js/bootstrap.bundle.min.js"></script>
</body>

</html>