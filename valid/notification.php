<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "radius";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$_SESSION['error'] = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['user_id'];
    $action = $_POST['action'];

    if ($action === 'approve') {
        $checkStmt = $conn->prepare("SELECT status FROM users WHERE id = ?");
        $checkStmt->bind_param("i", $userId);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $userData = $result->fetch_assoc();
        $checkStmt->close();

        if ($userData && $userData['status'] === 'active') {
            $updateStmt = $conn->prepare("UPDATE users SET request_type = 'completed' WHERE id = ?");
            $updateStmt->bind_param("i", $userId);
            $updateStmt->execute();
            $updateStmt->close();
        } else {
            $_SESSION['error'] = "Sorry! User is not active.";
        }
    } elseif ($action === 'reject') {
        $deleteStmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $deleteStmt->bind_param("i", $userId);
        $deleteStmt->execute();
        $deleteStmt->close();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch data
$newUsersQuery = "SELECT id, full_name, phone, created, status, request_type FROM users WHERE created >= NOW() - INTERVAL 1 MONTH";
$newUsersResult = $conn->query($newUsersQuery);
$newUsers = $newUsersResult->fetch_all(MYSQLI_ASSOC);

// Fetch pending requests count
$pendingRequestsResult = $conn->query("SELECT COUNT(*) as pending FROM users WHERE request_type IN ('new','update')");
$pendingRequests = $pendingRequestsResult->fetch_assoc();
$pendingCount = $pendingRequests['pending'] ?? 0;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
            --sidebar-bg: #2c3e50;
            --header-bg: #343a40;
            --primary-color: #3498db;
            --transition-speed: 0.3s;
            --success-color: #27ae60;
            --danger-color: #c0392b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            position: fixed;
            transition: all var(--transition-speed);
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-menu {
            padding: 20px 0;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .sidebar-menu a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            border-radius: 4px;
            margin: 5px 15px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-title {
            text-align: center;
            padding: 10px 0;
            margin-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all var(--transition-speed);
            min-height: 100vh;
        }

        .sidebar.collapsed~.main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Notification Table Styles */
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
        }

        .btn-action {
            padding: 8px 15px;
            font-weight: 500;
            border-radius: 5px;
            transition: transform 0.2s ease;
            margin-right: 5px;
        }

        .btn-approve {
            background-color: var(--success-color);
            color: white;
            border: none;
        }

        .btn-reject {
            background-color: var(--danger-color);
            color: white;
            border: none;
        }

        /* Header Styles */
        .admin-header {
            background: var(--header-bg);
            color: white;
            padding: 15px 20px;
            margin-top: -2em;
            margin-left: -1.5em;
            margin-bottom: 20px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Toggle Button */
        #toggleSidebar {
            position: absolute;
            right: 20px;
            top: 20px;
            background: var(--sidebar-bg);
            border: 2px solid white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            z-index: 1001;
            transition: all var(--transition-speed);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-menu">
            <div class="menu-title">
                <h4 class="m-3">Admin Panel</h4>
            </div>
            <button class="btn" id="toggleSidebar">
                <i class="fas fa-bars text-white"></i>
            </button>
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
                <span class="badge bg-danger"><?= $pendingCount ?></span>
            </a>
            <a href="selectusr.php">
                <i class="bi bi-person-lines-fill"></i>
                <span>Users Info</span>
            </a>
            <a href="setting.php">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="search.php">
                <i class="bi bi-search"></i>
                <span>Search</span> <a href="feed.php" class="nav-link">
                    <i class="fas fa-comments"></i><span>feedback</span>
                </a>
            </a>
            <a href="logout.php" class="mt-auto">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h2 class="m-0">notification </h2>
            <div>
                <span class="me-3">Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span>
                <span class="badge bg-light text-dark">Admin</span>
            </div>
        </div>

        <div class="table-container">
            <?php if (isset($_SESSION['error']) && !empty($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($_SESSION['error']);
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <table class="table">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Date Registered</th>
                        <th>Status</th>
                        <th>Request Type</th>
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
                                <td><?= htmlspecialchars($user['id']) ?></td>
                                <td><?= htmlspecialchars($user['full_name']) ?></td>
                                <td><?= htmlspecialchars($user['phone']) ?></td>
                                <td><?= htmlspecialchars($user['created']) ?></td>
                                <td><?= htmlspecialchars($user['status']) ?></td>
                                <td><?= match ($user['request_type']) {
                                        'new' => 'New Registration',
                                        'completed' => 'Completed',
                                        default => '-'
                                    } ?></td>
                                <td>
                                    <button onclick="handleAction(this, '<?= $user['id'] ?>', 'approve')"
                                        class="btn-action btn-approve">Approve</button>
                                    <button onclick="handleAction(this, '<?= $user['id'] ?>', 'reject')"
                                        class="btn-action btn-reject">Reject</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');

            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                toggleBtn.querySelector('i').classList.toggle('fa-bars');
                toggleBtn.querySelector('i').classList.toggle('fa-chevron-right');
            });

            // Mobile responsive check
            function checkMobile() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.add('collapsed');
                    toggleBtn.querySelector('i').classList.add('fa-chevron-right');
                }
            }
            checkMobile();
            window.addEventListener('resize', checkMobile);
        });

        // Form Handling
        function handleAction(button, userId, action) {
            const row = button.closest('tr');
            const status = row.cells[4].textContent.trim().toLowerCase();

            if (action === 'approve' && status !== 'active') {
                alert('User must be active to approve!');
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';

            const userIdInput = document.createElement('input');
            userIdInput.type = 'hidden';
            userIdInput.name = 'user_id';
            userIdInput.value = userId;

            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = action;

            form.appendChild(userIdInput);
            form.appendChild(actionInput);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>

</html>