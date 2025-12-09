<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: rgb(15, 245, 65);
            --sidebar-bg: #1a2332;
            --header-bg: #ffffff;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --hover-color: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7fa;
        }

        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: white;
            height: 100vh;
            position: fixed;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-nav {
            padding: 1rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
        }

        .content {
            margin-left: 260px;
            padding: 2rem;
            transition: margin 0.3s;
        }

        .header {

            padding: 1rem 1.5rem;
            margin-left: -2.2em;
            margin-top: -2em;
            color: white;
            background: var(--sidebar-bg);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .card {

            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border-bottom: none;
            padding: 1rem;
            font-weight: 600;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: rgba(0, 0, 0, 0.05);
        }

        .table tbody tr:hover {
            background-color: var(--hover-color);
        }

        .btn-icon {
            width: 34px;
            height: 34px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px !important;
            transition: all 0.2s ease;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background-color: var(--secondary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 500;
        }

        .status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
        }

        .status-active {
            background-color: var(--success-color);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
            }

            .sidebar-brand span {
                display: none;
            }

            .nav-link span {
                display: none;
            }

            .nav-link i {
                margin-right: 0;
            }

            .content {
                margin-left: 80px;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <h2 class="mb-0"><i class="fas fa-shield-alt"></i> <span>ADMIN</span></h2>
        </div>
        <nav class="sidebar-nav">
            <a href="admin_home.php" class="nav-link">
                <i class="fas fa-home"></i><span>Dashboard</span>
            </a>
            <hr>
            <a href="manage_users.php" class="nav-link active">
                <i class="fas fa-users-cog"></i><span>Manage Users</span>
            </a>
            <a href="notification.php" class="nav-link">
                <i class="fas fa-bell"></i><span>Notifications</span>
            </a>
            <a href="selectusr.php" class="nav-link">
                <i class="fas fa-info-circle"></i><span>Users Info</span>
            </a>
            <a href="setting.php" class="nav-link">
                <i class="fas fa-cog"></i><span>Settings</span>
            </a>
            <a href="searchfo.php" class="nav-link">
                <i class="fas fa-search"></i><span>Search</span>
            </a>
            <a href="feed.php" class="nav-link">
                <i class="fas fa-comments"></i><span>feedback</span>
            </a>
            <a href="logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </nav>
    </div>

    <div class="content">
        <div class="header d-flex align-items-center justify-content-between">
            <h4 class="mb-0 fw-bold">Staff Management</h4>
            <div class="d-flex align-items-center">
                <div class="avatar me-3"><?= strtoupper(substr($_SESSION['username'] ?? 'G', 0, 1)) ?></div>
                <div>
                    <small class="text-muted d-block">Welcome back</small>
                    <span class="fw-bold"><?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?></span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Staff Members</h5>
                <a href="signup.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Register New Staff
                </a>
            </div>

            <div class="card-body">
                <?php
                // Database connection code (same as original)
                $host = 'localhost';
                $dbname = 'radius';
                $username = 'root';
                $password = '';
                $conn = new mysqli($host, $username, $password, $dbname);
                if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

                function get_all_account($conn)
                {
                    $sql = "SELECT * FROM account";
                    $stmt = $conn->prepare($sql);
                    if ($stmt === false) die("Error preparing statement: " . $conn->error);
                    if (!$stmt->execute()) die("Error executing statement: " . $stmt->error);
                    $result = $stmt->get_result();
                    return $result->num_rows > 0 ? $result->fetch_all(MYSQLI_ASSOC) : [];
                }

                $accounts = get_all_account($conn);
                ?>

                <?php if (!empty($accounts)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($accounts as $account): ?>
                                    <tr>
                                        <td class="fw-bold">#<?= htmlspecialchars($account['id']) ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="status-indicator status-active"></span>
                                                <?= htmlspecialchars($account['full_name']) ?>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($account['username']) ?></td>
                                        <td><?= htmlspecialchars($account['email']) ?></td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?= htmlspecialchars($account['role']) ?>
                                            </span>
                                        </td>
                                        <td><?= date('M d, Y', strtotime($account['created_date'])) ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="edit.php?id=<?= $account['id'] ?>" class="btn btn-sm btn-warning btn-icon">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="delete.php?id=<?= $account['id'] ?>" class="btn btn-sm btn-danger btn-icon">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div class="mb-3">
                            <i class="fas fa-users-slash fa-3x text-muted"></i>
                        </div>
                        <h5 class="fw-bold">No staff members found</h5>
                        <p class="text-muted">Start by adding new staff members to your organization</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scroll and hover effects
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('mouseenter', () => {
                link.style.transform = 'translateX(5px)';
            });
            link.addEventListener('mouseleave', () => {
                link.style.transform = 'translateX(0)';
            });
        });
    </script>
</body>

</html>