<?php
// Check if session is already active before starting
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "radius";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch dashboard statistics
$accountData = $conn->query("SELECT COUNT(*) as totalAccounts FROM account")->fetch_assoc();
$usersData = $conn->query("SELECT COUNT(*) as totalUsers FROM users")->fetch_assoc();
$newUsersData = $conn->query("SELECT COUNT(*) as newUsers FROM users WHERE DATE(created) = CURDATE()")->fetch_assoc()['newUsers'];
$pendingRequests = $conn->query("SELECT COUNT(*) as pending FROM users WHERE request_type IN ('new','update')")->fetch_assoc();
// Updated query to count only feedback with suggest_type = 'new'
$newReportData = $conn->query("SELECT COUNT(*) as newFeedback FROM report WHERE DATE(created_date) = CURDATE() AND suggest_type = 'new'")->fetch_assoc()['newFeedback'];
// Fetch active/inactive users
$activeUsers = $conn->query("SELECT COUNT(*) as active FROM users WHERE status = 'active'")->fetch_assoc();
$inactiveUsers = $conn->query("SELECT COUNT(*) as inactive FROM users WHERE status = 'inactive'")->fetch_assoc();

// Fetch data for chart (last 6 months user registrations)
$chartData = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $query = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE_FORMAT(created, '%Y-%m') = '$month'");
    $result = $query->fetch_assoc();
    $chartData[] = [
        'month' => date('M Y', strtotime($month . '-01')),
        'count' => $result['count']
    ];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- Font Awesome for toggle icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
            --sidebar-bg: #2c3e50;
            --header-bg: #343a40;
            --primary-color: #3498db;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
            --info-color: #17a2b8;
            --purple-color: #9b59b6;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: rgb(139, 178, 218);
            overflow-x: hidden;
            margin: 0;
            height: 100vh;
        }

        .row {
            background-image: url(./a1.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: blue;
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
            overflow: hidden;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar.collapsed .sidebar-menu a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu a {
            justify-content: center;
            padding: 12px 0;
        }

        .sidebar.collapsed .sidebar-menu .badge {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu .menu-title {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu a i {
            margin-right: 0;
            font-size: 1.3rem;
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
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu a i {
            margin-right: 10px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: all var(--transition-speed);
        }

        .sidebar-menu .badge {
            margin-left: auto;
            transition: all var(--transition-speed);
        }

        .menu-title {
            text-align: center;
            padding: 10px 0;
            margin-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all var(--transition-speed);
        }

        /* Main Content Area */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all var(--transition-speed);
            min-height: 100vh;
        }

        .sidebar.collapsed~.main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Header Styles */
        .admin-header {
            position: sticky;
            top: 0;
            z-index: 999;
            background: #343a40;
            color: white;
            margin-bottom: 20px;
            margin-right: -1.56em;
            margin-top: -1.5em;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-left: -20px;
        }

        /* Main content adjustment */
        .main-content {
            margin-left: 250px;
        }

        /* Card Styles */
        .stat-card {
            max-height: 150px;
            border-radius: 10px;
            overflow: hidden;
            max-width: 300px;
            padding: 3px;
            justify-content: space-between;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            margin-bottom: 10px;
            border: groove;
            color: #2c3e50;
            /* Change text color to a contrasting one */
        }

        .stat-card .card-body {
            padding: 15px;
            color: rgb(0, 8, 1);
            /* Ensure the text is white for better visibility */
        }

        .stat-card .card-title {
            color: #fa0808;
            /* Ensure the title text is visible */
        }

        .stat-card .card-text {
            color: rgb(31, 7, 241);
            /* Slightly lighter color for description */
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .card-body {
            padding: 15px;
        }

        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.8;
            margin-bottom: 15px;
        }

        .bg-primary-custom {
            background-color: transparent;
        }

        .bg-success-custom {
            background-color: transparent;
        }

        .bg-warning-custom {
            background-color: transparent;
        }

        .bg-danger-custom {
            background-color: transparent;
        }

        .bg-info-custom {
            background-color: transparent;
        }

        .bg-purple-custom {
            background-color: transparent;
        }

        /* Chart container */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* Toggle button */
        #toggleSidebar {
            position: absolute;
            right: 200px;
            top: 20px;
            background: var(--sidebar-bg);
            border: 2px solid white;
            border-radius: 50%;
            width: 15px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            transition: all var(--transition-speed);
        }

        .sidebar.collapsed #toggleSidebar {
            right: 2px;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar.collapsed {
                width: 40px;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar.collapsed~.main-content {
                margin-left: 0;
            }

            #toggleSidebar {
                right: 20px;
                top: 10px;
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
            <button class="btn" id="toggleSidebar" aria-label="Toggle sidebar menu">
                <i class="fas fa-bars"></i>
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
                <span class="badge bg-danger"><?php echo $pendingRequests['pending']; ?></span>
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
                <span>back up file</span>
            </a>
            <a href="searchfo.php">
                <i class="bi bi-search"></i>
                <span>Search</span>
            </a>
            <a href="feed.php">
                <i class="fas fa-comments"></i>
                <span>feedback</span>
            </a>
            <a href="logout.php" class="mt-auto">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
                <hr>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h2 class="m-0">Admin Dashboard</h2>
            <div class="text-end">
                <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="badge bg-light text-dark">Admin</span>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-primary-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <h5 class="card-title"><?php echo $accountData['totalAccounts']; ?></h5>
                        <p class="card-text">Total Staff Members</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-success-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h5 class="card-title"><?php echo $usersData['totalUsers']; ?></h5>
                        <p class="card-text">Total System Residents</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-purple-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h5 class="card-title"><?php echo $activeUsers['active']; ?></h5>
                        <p class="card-text">Active Residents</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-info-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-person-x"></i>
                        </div>
                        <h5 class="card-title"><?php echo $inactiveUsers['inactive']; ?></h5>
                        <p class="card-text">Inactive Residents</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-warning-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <h5 class="card-title"><?php echo $pendingRequests['pending']; ?></h5>
                        <p class="card-text">Pending Requests</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-danger-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h5 class="card-title"><?php echo $newUsersData; ?></h5>
                        <p class="card-text">Today new Registrations</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card text-white bg-danger-custom">
                    <div class="card-body">
                        <div class="icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <h5 class="card-title"><?php echo $newReportData; ?></h5>
                        <p class="card-text">new feedback</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">User Registration Trends</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="registrationChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="m-0">© <?php echo date("Y"); ?> hermeta kebele. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize the chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('registrationChart').getContext('2d');
            const chartData = <?php echo json_encode($chartData); ?>;

            const labels = chartData.map(item => item.month);
            const data = chartData.map(item => item.count);

            const registrationChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'User Registrations',
                        data: data,
                        backgroundColor: 'rgba(52, 152, 219, 0.2)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 2,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: 'rgba(52, 152, 219, 1)',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Toggle sidebar
            const toggleSidebar = document.getElementById('toggleSidebar');
            const sidebar = document.getElementById('sidebar');

            toggleSidebar.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');

                // Change icon based on state
                const icon = this.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-chevron-right');
                } else {
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-bars');
                }
            });

            // Check if sidebar should be collapsed by default on mobile
            function checkScreenSize() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.add('collapsed');
                    const icon = toggleSidebar.querySelector('i');
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-chevron-right');
                } else {
                    sidebar.classList.remove('collapsed');
                    const icon = toggleSidebar.querySelector('i');
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-bars');
                }
            }

            // Run on load and resize
            checkScreenSize();
            window.addEventListener('resize', checkScreenSize);
        });
    </script>
</body>

</html>