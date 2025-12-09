<?php
session_start();

// Ensure the user is logged in and is an admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Database connection parameters for RADIUS
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'radius';

// Create connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission for updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $family_members = $_POST['family_members'];
    $age = $_POST['age'];
    $status = $_POST['status'];

    // Update query
    $stmt = $conn->prepare("UPDATE users SET full_name=?, family_members=?, age=?, status=? WHERE id=?");
    $stmt->bind_param("siisi", $full_name, $family_members, $age, $status, $id);

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">
                      Record updated successfully
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                   </div>';
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                      Error updating record: ' . $conn->error . '
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                   </div>';
    }
    $stmt->close();
}

// Fetch data from users table
$sql = "SELECT id, full_name, family_members, age, status FROM users";
$result = $conn->query($sql);

// Fetch pending requests with error handling
$pendingRequestsResult = $conn->query("SELECT COUNT(*) as pending FROM users WHERE request_type IN ('new','update')");
if ($pendingRequestsResult === false) {
    die("Query failed: " . $conn->error);
}
$pendingRequests = $pendingRequestsResult->fetch_assoc();
$pendingCount = isset($pendingRequests['pending']) ? $pendingRequests['pending'] : 0;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }

        .table thead th {
            background-color: #343a40;
            color: white;
            font-weight: 500;
        }

        .table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-edit:hover {
            background-color: #e0a800;
        }

        .edit-form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .status-active {
            color: #28a745;
            font-weight: 500;
        }

        .status-inactive {
            color: #dc3545;
            font-weight: 500;
        }

        .action-btns {
            white-space: nowrap;
        }

        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 80px;
            --sidebar-bg: #2c3e50;
            --header-bg: #343a40;
            --primary-color: #3498db;
            --transition-speed: 0.3s;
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
            margin-top: -2.89em;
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

        .sidebar-menu .badge {
            margin-left: auto;
            transition: all var(--transition-speed);
        }

        /* Main Content Area */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: all var(--transition-speed);
            min-height: 100vh;
            padding-top: 80px;
            /* Adjusted for fixed header */
        }

        .sidebar.collapsed~.main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Header Styles */
        .admin-header {
            text-align: left;
            margin-left: 14.8em;
            position: fixed;
            /* Changed to fixed */
            top: 0;
            left: 0;
            /* Span the full width */
            width: 100%;
            /* Full width */
            z-index: 999;
            /* Keep z-index */
            background: var(--header-bg);
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px;
            /* Added padding for better appearance */
        }

        /* Toggle button */
        #toggleSidebar {
            position: absolute;
            right: 20px;
            top: 30px;
            background: var(--sidebar-bg);
            border: 2px solid white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            transition: all var(--transition-speed);
        }

        #toggleSidebar:hover {
            background: var(--primary-color);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                height: auto;
            }

            .sidebar.collapsed {
                width: 40px;
            }

            .main-content {
                margin-left: 0;
                padding-top: 60px;
                /* Adjusted for smaller screens */
            }

            .sidebar.collapsed.main-content {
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
                <h4 class="m-3">Admin</h4>
                <hr>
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
                <span class="badge bg-danger"><?php echo $pendingCount; ?></span>
            </a>
            <a href="selectusr.php">
                <i class="bi bi-person-lines-fill"></i>
                <span>Users Info</span>
            </a>
            <a href="">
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
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h2 class="m-0">Admin setting</h2>
            <div class="text-end">
                <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <span class="badge bg-light text-dark">Admin</span>
            </div>
        </div>

        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h3 class="mb-0"><i class="fas fa-users me-2"></i> Users Access and Permission</h3>
                        </div>
                        <div class="card-body">
                            <?php if (isset($message)) echo $message; ?>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Full Name</th>
                                            <th>Family Members</th>
                                            <th>Age</th>
                                            <th>Status</th>
                                            <th class="text-end">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $status_class = $row['status'] == 'active' ? 'status-active' : 'status-inactive';
                                                echo "<tr>
                                                        <td>{$row['id']}</td>
                                                        <td>{$row['full_name']}</td>
                                                        <td>{$row['family_members']}</td>
                                                        <td>{$row['age']}</td>
                                                        <td><span class='{$status_class}'><i class='fas fa-circle me-1'></i>" . ucfirst($row['status']) . "</span></td>
                                                        <td class='text-end action-btns'>
                                                            <button class='btn btn-sm btn-edit' onclick=\"showEditForm('form-{$row['id']}')\">
                                                                <i class='fas fa-edit me-1'></i>Edit
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan='6'>
                                                            <form id='form-{$row['id']}' class='edit-form' method='post'>
                                                                <div class='row g-3'>
                                                                    <div class='col-md-3'>
                                                                        <label class='form-label'>Full Name</label>
                                                                        <input type='text' class='form-control' name='full_name' value='{$row['full_name']}' required>
                                                                    </div>
                                                                    <div class='col-md-2'>
                                                                        <label class='form-label'>Family Members</label>
                                                                        <input type='number' class='form-control' name='family_members' value='{$row['family_members']}' required>
                                                                    </div>
                                                                    <div class='col-md-2'>
                                                                        <label class='form-label'>Age</label>
                                                                        <input type='number' class='form-control' name='age' value='{$row['age']}' required>
                                                                    </div>
                                                                    <div class='col-md-2'>
                                                                        <label class='form-label'>Status</label>
                                                                        <select class='form-select' name='status' required>
                                                                            <option value='active'" . ($row['status'] == 'active' ? ' selected' : '') . ">Active</option>
                                                                            <option value='inactive'" . ($row['status'] == 'inactive' ? ' selected' : '') . ">Inactive</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class='col-md-3 d-flex align-items-end'>
                                                                        <input type='hidden' name='id' value='{$row['id']}'>
                                                                        <button type='submit' class='btn btn-primary me-2' name='update'>
                                                                            <i class='fas fa-save me-1'></i>Update
                                                                        </button>
                                                                        <button type='button' class='btn btn-outline-secondary' onclick=\"hideEditForm('form-{$row['id']}')\">
                                                                            <i class='fas fa-times me-1'></i>Compress
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='6' class='text-center py-4'>No users found</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <div class="container">
            <p class="m-0">© <?php echo date("Y"); ?> Jimma University. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showEditForm(formId) {
            document.getElementById(formId).style.display = 'block';
            // Scroll to the form for better UX
            document.getElementById(formId).scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        function hideEditForm(formId) {
            document.getElementById(formId).style.display = 'none';
        }

        // Auto-hide alerts after 5 seconds
        window.setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>

</html>