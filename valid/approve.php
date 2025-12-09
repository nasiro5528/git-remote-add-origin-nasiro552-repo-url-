<?php
session_start();

// Ensure the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$servername = "localhost"; // your server name
$username = "root"; // your database username
$password = ""; // your database password
$dbname = "radius"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch new registrations
$newUsersQuery = "SELECT id, full_name, phone, email, created, notification_message FROM users WHERE created >= NOW() - INTERVAL 1 MONTH";
$newUsersResult = $conn->query($newUsersQuery);
$newUsers = $newUsersResult->fetch_all(MYSQLI_ASSOC);

// Approve or reject user functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['user_id'];
    $action = $_POST['action'];

    // Update user status based on action
    if ($action === 'approve') {
        $updateQuery = "UPDATE users SET status = 'approved' WHERE id = ?";
    } else if ($action === 'reject') {
        $updateQuery = "UPDATE users SET status = 'rejected' WHERE id = ?";
    }

    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();

    // Redirect to avoid form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Notifications</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">
        <h2>New User Registrations</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Date Registered</th>
                    <th>Notification Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($newUsers)): ?>
                    <tr>
                        <td colspan="7" class="text-center">No new registrations.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($newUsers as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['created']); ?></td>
                            <td><?php echo htmlspecialchars($user['notification_message']); ?></td>
                            <td>
                                <button type="button" onclick="handleAction('<?php echo $user['id']; ?>', 'approve')" class="btn btn-success">Approve</button>
                                <button type="button" onclick="handleAction('<?php echo $user['id']; ?>', 'reject')" class="btn btn-danger">Reject</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function handleAction(userId, action) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = ''; // Current page

            const inputId = document.createElement('input');
            inputId.type = 'hidden';
            inputId.name = 'user_id';
            inputId.value = userId;
            form.appendChild(inputId);

            const inputAction = document.createElement('input');
            inputAction.type = 'hidden';
            inputAction.name = 'action';
            inputAction.value = action;
            form.appendChild(inputAction);

            document.body.appendChild(form);
            form.submit();
        }
    </script>

</body>

</html>