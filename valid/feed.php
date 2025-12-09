<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            background-color: #2c3e50;
            margin-top: 3em;
            width: 200px;

            color: white;
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow-y: auto;
        }

        .sidebar h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            margin: 15px 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 5px;
        }

        .sidebar ul li a.active {
            background-color: #007bff;
        }

        .main-content {
            margin-left: 100px;
            margin-right: -100px;
            flex-grow: 1;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .header {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .feed-report {
            margin-top: 80px;
            /* Adjust for header height */
            margin-bottom: 60px;
            /* Adjust for footer height */
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .feed-report table {
            width: 100%;
            border-collapse: collapse;
        }

        .feed-report th,
        .feed-report td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .feed-report th {
            background-color: #333;
            color: white;
        }

        .feed-report .action-btn {
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }

        .feed-report .delete-btn {
            background-color: #dc3545;
        }

        .footer {
            text-align: center;
            padding: 10px;
            background-color: #2c3e50;
            color: white;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="sidebar">
            <h2></h2>
            <ul>
                <li><a href="admin_home.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a></li>
                <li><a href="notification.php"><i class="fas fa-bell"></i> Notifications</a></li>
                <li><a href="selectusr.php"><i class="fas fa-info-circle"></i> Users Info</a></li>
                <li><a href="setting.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="searching.php"><i class="fas fa-search"></i> Search</a></li>
                <li><a href="feed.php"><i class="fas fa-comments"></i> Feedback</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Admin Dashboard</h1>
            </div>

            <div class="feed-report">
                <h2>Feed Report</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Suggestions</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Database connection
                        $host = 'localhost';
                        $db = 'radius';
                        $user = 'root';
                        $pass = '';

                        // Create connection
                        $conn = new mysqli($host, $user, $pass, $db);

                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }

                        // Fetch data
                        $sql = "SELECT * FROM report";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['suggestions']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['suggest_type']) . "</td>";
                                echo "<td><a href='delete.php?id=" . $row['id'] . "' class='action-btn delete-btn'>Delete</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>No records found.</td></tr>";
                        }

                        // Close connection
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="footer">
                <p>© 2025 Jimma University. All rights reserved.</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap and Font Awesome JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>