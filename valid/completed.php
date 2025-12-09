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

// Fetch completed accounts
$stmt = $conn->prepare("SELECT * FROM account WHERE status = ?");
$status = 2; // Assuming '2' is for Completed
$stmt->bind_param("i", $status);
$stmt->execute();
$result = $stmt->get_result();

$completedAccounts = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Accounts</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.5/css/bootstrap.min.css">
    <style>
        table {
            border: 1px solid #dee2e6;
            border-collapse: separate;
            /* Prevents collapsing */
            border-spacing: 0;
            /* Optional: adjust spacing between cells */
        }

        th,
        td {
            border: 1px solid #dee2e6;
            /* Border for each cell */
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Completed Accounts</h2>
        <?php if (!empty($completedAccounts)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($completedAccounts as $account): ?>
                        <tr>
                            <td><?= htmlspecialchars($account['id']) ?></td>
                            <td><?= htmlspecialchars($account['username']) ?></td>
                            <td><?= htmlspecialchars($account['status']) ?></td>
                            <td><?= htmlspecialchars($account['role']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= htmlspecialchars($account['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete.php?id=<?= htmlspecialchars($account['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                No completed accounts found.
            </div>
        <?php endif; ?>
        <a href="pending.php" class="btn btn-secondary mt-3">View Pending Accounts</a>
    </div>
</body>

</html>