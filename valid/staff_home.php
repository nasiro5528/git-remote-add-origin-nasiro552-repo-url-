<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'staff') {
    $_SESSION['error'] = "Access Denied: Staff login required.";
    header("Location: index.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "radius");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch all stats from users table
$totalResidents = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$todayRegistrations = $conn->query("SELECT COUNT(*) AS count FROM users WHERE DATE(created) = CURDATE()")->fetch_assoc()['count'];
$pendingRequests = $conn->query("SELECT COUNT(*) AS count FROM users WHERE request_type IN ('new','update')")->fetch_assoc()['count'];
$inactiveResidents = $conn->query("SELECT COUNT(*) AS count FROM users WHERE status = 'inactive'")->fetch_assoc()['count'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebele Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
            --header-bg: #2c3e50;
            --sidebar-bg: #34495e;
            --primary-color: #3498db;
            --warning-color: #f39c12;
            --success-color: #2ecc71;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            padding: 0px;
        }

        #mainContent {
            background-image: url('./staff.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: white;
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-menu a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            border-radius: 4px;
            margin: 5px 10px;
            transition: all 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu a i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .sidebar.collapsed .menu-text {
            display: none;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all 0.3s;
            min-height: 100vh;
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        .dashboard-header {
            background: var(--header-bg);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            margin-left: -1.8em;
            margin-right: -1em;
            margin-top: -2em;
            margin-bottom: 20px;
        }

        .stat-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
            color: #3498db;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            padding: 20px;
        }

        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-collapsed-width);
            }

            .sidebar .menu-text {
                display: none;
            }

            .main-content {
                margin-left: var(--sidebar-collapsed-width);
            }

            .d-flex justify-content-between {
                background-color: transparent !important;
            }

            .p-3 {
                margin-top: -4em;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="d-flex flex-column h-100">
            <div class="p-3 text-center">
                <h4 class="m-0 d-none d-lg-block">Kebele System</h4>
                <button class="btn btn-link text-white p-0 d-none d-lg-block" id="toggleSidebar">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <hr>
            <div class="sidebar-menu flex-grow-1">
                <a href="staff_home.php" class="active">
                    <i class="bi bi-speedometer2"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
                <a href="register.php">
                    <i class="bi bi-person-plus"></i>
                    <span class="menu-text">Register Resident</span>
                </a>
                <a href="manage_residents.php">
                    <i class="bi bi-people"></i>
                    <span class="menu-text">Manage Residents</span>
                </a>
                <a href="create_feed.php">
                    <i class="bi bi-graph-up"></i>
                    <span class="menu-text">Reports</span>
                </a>
                <a href="birth.php">
                    <i class="bi bi-people"></i>
                    <span class="menu-text">Birth Date Card</span>
                </a>
                <a href="print.php">
                    <i class="bi bi-people"></i>
                    <span class="menu-text">Generate ID</span>
                </a>
            </div>
            <div class="p-3" style="margin-top: -4em;">
                <a href="logout.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="menu-text ms-2">Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="m-0">Staff Dashboard</h2>
                <div class="text-end">
                    <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <span class="badge bg-light text-dark">Staff</span>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4 g-3">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Total Residents</h6>
                                <h3><?php echo $totalResidents; ?></h3>
                            </div>
                            <div class="icon text-primary">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Pending Requests</h6>
                                <h3><?php echo $pendingRequests; ?></h3>
                            </div>
                            <div class="icon text-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Inactive Residents</h6>
                                <h3><?php echo $inactiveResidents; ?></h3>
                            </div>
                            <div class="icon text-danger">
                                <i class="bi bi-person-x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card bg-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted">Today's Registrations</h6>
                                <h3><?php echo $todayRegistrations; ?></h3>
                            </div>
                            <div class="icon text-success">
                                <i class="bi bi-person-plus"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
            document.getElementById('mainContent').classList.toggle('expanded');
        });
    </script>
</body>

</html>