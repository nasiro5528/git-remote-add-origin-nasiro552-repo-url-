<?php
// Start session and check if the user is an admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Database configuration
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

// Initialize variables
$user_record = null;
$error_message = '';
$search_id = isset($_POST['search_id']) ? (int)$_POST['search_id'] : null;

// Handle search form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_id'])) {
    $search_id = (int)$_POST['search_id'];
    if ($search_id > 0) {
        // Fetch specific resident data by ID
        $stmt = $conn->prepare("SELECT id, full_name, phone, age, current_address, upload_file, gender FROM users WHERE id = ?");
        $stmt->bind_param("i", $search_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_record = $result->fetch_assoc();
        $stmt->close();

        if (!$user_record) {
            $error_message = "No resident found for ID: $search_id";
        }
    } else {
        $error_message = "Please enter a valid user ID.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident ID Card Search</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --ethio-green: #078930;
            --ethio-yellow: #FCDD09;
            --ethio-red: #DA121A;
            --ethio-blue: #0F47AF;
            --card-bg: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --sidebar-bg: #2c3e50;
            --sidebar-hover: #34495e;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 200px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--sidebar-bg);
            padding-top: 20px;
            transition: all 0.3s;
        }

        .sidebar .nav-item {
            padding: 10px 15px;
            color: #fff;
            text-decoration: none;
            display: block;
        }

        .sidebar .nav-item:hover {
            background-color: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar .nav-item i {
            margin-right: 10px;
        }

        /* Header Styles */
        .header {
            background-color: #34495e;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            margin-left: -4em;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            z-index: 1000;
        }

        .header .welcome {
            font-size: 0.9rem;
        }

        /* Search Container Styles */
        .search-container {
            max-width: 600px;
            width: 100%;
            margin: 80px auto 30px auto;
            /* Adjusted to avoid header overlap */
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .search-container:hover {
            transform: translateY(-2px);
        }

        .search-container h3 {
            text-align: center;
            margin-bottom: 20px;
            color: #003087;
            font-size: 1.5rem;
        }

        .search-container .form-label {
            font-weight: bold;
            color: #333;
        }

        .search-container .form-control {
            border-radius: 5px;
            border: 1px solid #ced4da;
        }

        .search-container .btn-primary {
            background-color: #003087;
            border: none;
            border-radius: 5px;
            padding: 10px;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .search-container .btn-primary:hover {
            background-color: #002266;
        }

        /* ID Card Styles */
        .id-card {
            max-width: 550px;
            width: 100%;
            min-height: 320px;
            border-radius: 15px;
            margin: 0 auto 20px auto;
            background: var(--card-bg);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            position: relative;
            border: 2px solid var(--ethio-green);
        }

        .id-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }

        .card-content {
            padding: 20px;
            text-align: left;
            margin-top: 140px;
        }

        .ethio-flag {
            width: 50px;
            position: absolute;
            top: 10px;
            left: 10px;
            opacity: 0.8;
        }

        .photo-placeholder {
            width: 100px;
            height: 100px;
            margin-right: -1em;
            margin-top: -1em;
            border: 4px solid var(--ethio-green);
            border-radius: 50%;
            background: #fff;
            position: absolute;
            top: 20px;
            right: 20px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .profile-picture {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .detail-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            font-size: 0.95rem;
            color: var(--text-primary);
            border-bottom: 1px solid #e2e8f0;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-icon {
            color: var(--ethio-green);
            width: 18px;
            margin-right: 10px;
        }

        .detail-label {
            font-weight: 600;
            color: var(--text-secondary);
            margin-right: 8px;
        }

        .qr-code {
            width: 70px;
            height: 70px;
            background: #f8f9fa;
            border: 1px solid #e2e8f0;
            margin: 15px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--ethio-blue);
            text-transform: uppercase;
            position: absolute;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            margin: 0;
        }

        .card-subtitle {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--ethio-green);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: absolute;
            top: 15px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            margin: 0;
            max-width: 80%;
            line-height: 1.3;
            padding: 5px;
        }

        .details-container {
            margin-top: 20px;
        }

        .print-btn {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background-color: var(--ethio-green);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .print-btn:hover {
            background-color: var(--ethio-blue);
        }

        /* Content Centering */
        .content {
            margin-left: 200px;
            /* Matches sidebar width */
            display: flex;
            flex-direction: column;
            align-items: center;
            width: calc(100% - 200px);
            padding-top: 80px;
            /* Space for header */
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }

            .id-card.printing,
            .id-card.printing * {
                visibility: visible;
            }

            .id-card.printing {
                position: absolute;
                left: 0;
                top: 0;
                width: 550px;
                margin: 0;
                box-shadow: none;
            }

            .print-btn,
            .search-container,
            .header,
            .sidebar {
                display: none;
            }
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .id-card {
                width: 400px;
                min-height: 280px;
            }

            .photo-placeholder {
                width: 90px;
                height: 90px;
                top: 15px;
                right: 15px;
            }

            .ethio-flag {
                width: 45px;
            }

            .card-title {
                font-size: 2px;
                top: 90px;
            }

            .card-subtitle {
                font-size: 0.65rem;
                max-width: 80%;
                margin-left: -1em;
                top: 10px;
                padding: 5px;
            }

            .card-content {
                margin-top: 80px;
            }

            .search-container {
                width: 90%;
                margin: 80px auto 20px auto;
                padding: 15px;
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding-top: 60px;
            }

            .header {
                left: 0;
                margin-left: 0;
            }
        }
    </style>
</head>

<body class="bg-light">
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-white p-3">Kebele System</h4>
        <a href="staff_home.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="register.php" class="nav-item"><i class="fas fa-user-plus"></i> Register Resident</a>
        <a href="manage_residents.php" class="nav-item"><i class="fas fa-users"></i> Manage Residents</a>
        <a href="create_feed.php" class="nav-item"><i class="fas fa-chart-bar"></i> Reports</a>
        <a href="id.php" class="nav-item"><i class="fas fa-id-card"></i> Generate ID</a>
        <a href="logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Header -->
    <div class="header">
        <h5>Staff Dashboard</h5>
        <span class="welcome">Welcome, staff123 <button class="btn btn-sm btn-secondary">Staff</button></span>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Search Form -->
        <div class="search-container">
            <h3 class="text-center">Search Resident ID by User ID</h3>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="search_id" class="form-label">User ID:</label>
                    <input type="number" class="form-control" id="search_id" name="search_id" value="<?php echo htmlspecialchars($search_id ?? ''); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>

        <!-- Resident ID Card Display -->
        <?php if ($user_record): ?>
            <div class="id-card" id="card-0">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/Flag_of_Ethiopia.svg/800px-Flag_of_Ethiopia.svg.png" class="ethio-flag" alt="Ethiopian Flag">
                <div class="photo-placeholder">
                    <img src="<?php echo htmlspecialchars($user_record['upload_file'] ?? ''); ?>" class="profile-picture" alt="Profile Picture">
                </div>
                <div class="card-subtitle">Ethiopia Federal Democratic Republic Oromia Region Jimma Zone Resident ID</div>
                <div class="card-title"></div>
                <div class="card-content">
                    <div class="details-container">
                        <div class="detail-item">
                            <i class="fas fa-id-card detail-icon"></i>
                            <span class="detail-label">ID:</span> <?php echo htmlspecialchars($user_record['id']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-user detail-icon"></i>
                            <span class="detail-label">Name:</span> <?php echo htmlspecialchars($user_record['full_name']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-venus-mars detail-icon"></i>
                            <span class="detail-label">Gender:</span> <?php echo htmlspecialchars($user_record['gender']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-calendar-alt detail-icon"></i>
                            <span class="detail-label">Age:</span> <?php echo htmlspecialchars($user_record['age']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-phone detail-icon"></i>
                            <span class="detail-label">Phone:</span> <?php echo htmlspecialchars($user_record['phone']); ?>
                        </div>
                        <div class="detail-item">
                            <i class="fas fa-map-marker-alt detail-icon"></i>
                            <span class="detail-label">Address:</span> <?php echo htmlspecialchars($user_record['current_address']); ?>
                        </div>
                        <div class="qr-code">
                            <i class="fas fa-qrcode fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
                <button class="print-btn" onclick="printCard(0)">Print</button>
            </div>
        <?php elseif ($error_message): ?>
            <div class="col-12 text-center">
                <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
            </div>
        <?php endif; ?>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function printCard(index) {
            const card = document.getElementById('card-' + index);
            card.classList.add('printing');
            window.print();
            card.classList.remove('printing');
        }
    </script>
</body>

</html>