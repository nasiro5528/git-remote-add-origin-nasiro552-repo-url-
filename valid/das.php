<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "radius";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch total users
$sqlUsers = "SELECT COUNT(*) AS total FROM account";
$resultUsers = $conn->query($sqlUsers);
$totalUsers = $resultUsers->fetch_assoc()['total'];

// Fetch pending notifications
$sqlNotifications = "SELECT COUNT(*) AS pending FROM notifications WHERE status = 'pending'";
$resultNotifications = $conn->query($sqlNotifications);
$pendingNotifications = $resultNotifications->fetch_assoc()['pending'];

// Fetch active subscriptions (using status column)
$sqlSubscriptions = "SELECT COUNT(*) AS active FROM account WHERE status = 'active'";
$resultSubscriptions = $conn->query($sqlSubscriptions);

if ($resultSubscriptions) {
    $activeSubscriptions = $resultSubscriptions->fetch_assoc()['active'];
} else {
    echo "Error fetching active subscriptions: " . $conn->error;
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f4f8;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #333;
        }

        p {
            font-size: 1.2em;
            color: #666;
        }

        .btn {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background-color: #2196F3;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #1976D2;
        }
    </style>
</head>

<body>

    <div class="dashboard">
        <div class="card">
            <h2>Total Users</h2>
            <p><?php echo $totalUsers; ?></p>
            <a href="manage_users.php" class="btn">Manage Users</a>
        </div>
        <div class="card">
            <h2>Pending Notifications</h2>
            <p><?php echo $pendingNotifications; ?></p>
            <a href="manage_notifications.php" class="btn">Manage Notifications</a>
        </div>
        <div class="card">
            <h2>Active Subscriptions</h2>
            <p><?php echo $activeSubscriptions; ?></p>
            <a href="manage_subscriptions.php" class="btn">Manage Subscriptions</a>
        </div>
    </div>

</body>

</html>