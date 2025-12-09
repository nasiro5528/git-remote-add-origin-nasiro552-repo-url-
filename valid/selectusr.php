<?php
session_start();

// Ensure the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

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

// SQL query to fetch data with role instead of age
$sql = "SELECT id, full_name, phone, role, family_members, current_address, status, upload_file FROM users";
$result = $conn->query($sql);

// Fetch pending requests count
$pendingCount = $conn->query("SELECT COUNT(*) as pending FROM users WHERE request_type IN ('new', 'update')")->fetch_assoc()['pending'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            position: fixed;
            transition: width 0.3s;
            z-index: 1000;
            overflow: hidden;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar.collapsed {
            width: 80px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            border-radius: 4px;
            margin: 5px 15px;
            transition: background 0.3s, padding-left 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
            padding-left: 20px;
        }

        .admin-header {
            position: sticky;
            top: 0;
            z-index: 999;
            background: #343a40;
            color: white;
            padding: 15px 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .table-container {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
            margin-left: 20px;
        }

        .add-new-btn {
            background: #28a745;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.3s;
            margin-bottom: 20px;
        }

        .add-new-btn:hover {
            background: #218838;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            padding: 16px 24px;
            border-bottom: 2px solid #e2e8f0;
            text-align: left;
        }

        td {
            padding: 16px 24px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .address-cell {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .image-cell img {
            max-width: 100px;
            max-height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-menu">
            <div class="menu-title">
                <h4 class="m-3">Admin</h4>
            </div>

            <button class="btn" id="toggleSidebar" aria-label="Toggle sidebar menu">
                <i class="fas fa-bars"></i>
            </button>
            <hr>
            <a href="admin_home.php" class="active">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="manage_users.php">
                <i class="bi bi-people"></i>
                <span>Manage Users</span>
            </a>
            <a href="notification.php">
                <i class="bi bi-bell"></i>
                <span>Notifications</span>
                <span class="badge bg-danger"><?php echo $pendingCount; ?></span>
            </a>
            <a href="selectusr.php">
                <i class="bi bi-person-lines-fill"></i>
                <span>Users Info</span>
            </a>
            <a href="setting.php">
                <i class="bi bi-plus-circle"></i>
                <span>Setting</span>
            </a>
            <a href="amaaf.php">
                <i class="bi bi-person-lines-fill"></i>
                <span>Back Up File</span>
            </a>
            <a href="searchfo.php">
                <i class="bi bi-search"></i>
                <span>Search</span>
                <a href="feed.php" class="nav-link">
                    <i class="fas fa-comments"></i><span>feedback</span>
                </a>
            </a>
            <a href="logout.php" class="mt-auto">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
            <hr>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" style="margin-left: 250px;">
        <div class="admin-header">
            <h2 class="m-0">Admin Dashboard</h2>
            <div class="text-end">
                <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="badge bg-light text-dark">Admin</span>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <a href="register.php" class="add-new-btn">
                Add New User
            </a>

            <?php if ($result->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Family</th>
                            <th>Address</th>
                            <th>Photo</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                                <td>
                                    <?php
                                    $role = $row["role"] ?? 'N/A';
                                    echo htmlspecialchars($role === '0' ? 'Not Set' : $role);
                                    ?>
                                </td>
                                <td><?php echo $row["family_members"] ?? '0'; ?></td>
                                <td class='address-cell'><?php echo htmlspecialchars($row["current_address"] ?? 'Not provided'); ?></td>
                                <td class='image-cell'>
                                    <?php if ($row["upload_file"] && file_exists($row["upload_file"])): ?>
                                        <img src="<?php echo htmlspecialchars($row["upload_file"]); ?>" alt="User Photo">
                                    <?php else: ?>
                                        <span>No photo</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class='status-badge <?php echo strtolower($row['status']) === 'active' ? 'status-active' : 'status-inactive'; ?>'>
                                        <?php echo htmlspecialchars($row["status"]); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href='javascript:void(0);' onclick='handleEdit(<?php echo $row["id"]; ?>, "<?php echo addslashes($row["status"]); ?>")' class='action-btn edit-btn'>Edit</a>
                                    <a href='javascript:void(0);' onclick='handleDelete(<?php echo $row["id"]; ?>, "<?php echo addslashes($row["status"]); ?>")' class='action-btn delete-btn'>Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 40px">
                    <h3 style="color: #64748b; margin-bottom: 20px">No users found</h3>
                    <a href="register.php" class="add-new-btn">Add First User</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function handleEdit(userId, status) {
            if (status.toLowerCase() !== 'active') {
                alert("Sorry! You cannot access it now.");
            } else {
                window.location.href = 'edit_user.php?id=' + userId;
            }
        }

        function handleDelete(userId, status) {
            if (status.toLowerCase() !== 'active') {
                alert("Sorry! You cannot access it now.");
            } else {
                window.location.href = 'user_delt.php?id=' + userId;
            }
        }
    </script>

</body>

</html>

<?php $conn->close(); ?>