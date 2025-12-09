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

// Function to get accounts
function get_all_account($conn)
{
    // Prepare the SQL statement
    $mysqli = "SELECT * FROM account WHERE status = ?";
    $stmt = $conn->prepare($mysqli);

    // Check if statement preparation was successful
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $status = 2; // Example status to filter
    $stmt->bind_param("i", $status); // Bind the parameter

    // Execute the statement
    if (!$stmt->execute()) {
        die("Error executing statement: " . $stmt->error);
    }

    // Get the result set
    $result = $stmt->get_result();

    // Fetch results
    $account = ($result->num_rows > 0) ? $result->fetch_all(MYSQLI_ASSOC) : [];

    $stmt->close(); // Close the statement
    return $account; // Return the account data
}

// Fetch accounts from the database
$accounts = get_all_account($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.5/css/bootstrap.min.css">
    <style>
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border: 1px solid #dee2e6;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .table tr:hover {
            background-color: #e9ecef;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2 class="mb-4">Account List</h2>

        <?php if (!empty($accounts)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($accounts as $account): ?>
                        <tr>
                            <td><?= htmlspecialchars($account['id']) ?></td>
                            <td><?= htmlspecialchars($account['username']) ?></td>
                            <td><?= htmlspecialchars($account['status']) ?></td>
                            <td><?= htmlspecialchars($account['role']) ?></td>
                            <td><?= htmlspecialchars($account['created_at']) ?></td>
                            <td>
                                <a href="delete.php?id=<?= htmlspecialchars($account['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                <a href="edit.php?id=<?= htmlspecialchars($account['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning" role="alert">
                <p>No accounts found.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.5/js/bootstrap.min.js"></script>
</body>

</html>

<?php
// Close the connection after all operations
$conn->close();
?>