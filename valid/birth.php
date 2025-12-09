<?php
// Start session and check if the user is an admin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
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

// Initialize variables
$user_record = null;
$error_message = '';
$search_id = null;

// Handle search form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_id'])) {
    $search_id = (int)$_POST['search_id'];
    if ($search_id > 0) {
        // Fetch the specified fields
        $stmt = $conn->prepare("SELECT full_name, phone, birth_date, age,  current_address FROM users WHERE id = ?");
        $stmt->bind_param("i", $search_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user_record = $result->fetch_assoc();
        $stmt->close();

        if (!$user_record) {
            $error_message = "No user record found for ID: $search_id";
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
    <title>Birth Certificate Card</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f0f0f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .search-container {
            max-width: 600px;
            width: 100%;
            margin-bottom: 30px;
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

        .certificate-card {
            max-width: 800px;
            width: 100%;
            background-color: white;
            border: 5px solid #003087;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .flag img {
            width: 120px;
            height: auto;
            margin-bottom: 15px;
        }

        .title {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            margin: 5px 0;
        }

        .subtitle {
            font-size: 26px;
            font-weight: bold;
            color: #000;
            margin: 5px 0;
        }

        .certificate-body {
            font-size: 18px;
            line-height: 1.6;
        }

        .certificate-body .row {
            margin-bottom: 15px;
        }

        .certificate-body .label {
            font-weight: bold;
            color: #000;
            width: 200px;
            display: inline-block;
        }

        .certificate-body .value {
            color: #000;
            display: inline-block;
            width: calc(100% - 200px);
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            border-top: 2px solid #000;
            padding-top: 15px;
            font-size: 16px;
            color: #555;
        }

        .error-message {
            color: #dc3545;
            text-align: center;
            margin-top: 15px;
            font-size: 1.1rem;
        }

        .print-button {
            text-align: center;
            margin-top: 20px;
        }

        .print-button .btn-primary {
            background-color: #003087;
            border: none;
            border-radius: 5px;
            padding: 12px 30px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: background-color 0.2s, transform 0.2s;
        }

        .print-button .btn-primary:hover {
            background-color: #002266;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .certificate-card {
                width: 90%;
                padding: 20px;
            }

            .certificate-body .label {
                width: 150px;
            }

            .certificate-body .value {
                width: calc(100% - 150px);
            }

            .search-container {
                width: 90%;
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <!-- Search Form -->
    <div class="search-container">
        <h3 class="text-center">Search Birth Certificate by User ID</h3>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="search_id" class="form-label">User ID:</label>
                <input type="number" class="form-control" id="search_id" name="search_id" value="<?php echo htmlspecialchars($search_id ?? ''); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Search</button>
        </form>
        <?php if ($error_message): ?>
            <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>
    </div>

    <!-- Birth Certificate Card Display -->
    <?php if ($user_record): ?>
        <div class="certificate-card">
            <!-- Header Section -->
            <div class="header">
                <div class="flag">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/Flag_of_Ethiopia.svg/1200px-Flag_of_Ethiopia.svg.png" alt="Ethiopian Flag">
                </div>
                <div class="title">
                    FEDERAL DEMOCRATIC REPUBLIC OF ETHIOPIA VITAL EVENT REGISTRATION AGENCY
                    OROMIA REGION JIMMA ZONE HERMETA KEBELE
                </div>
                <div class="subtitle">
                    BIRTH CERTIFICATE
                </div>
            </div>

            <!-- Certificate Body -->
            <div class="certificate-body">
                <div class="row">
                    <div class="col-4 label">Full Name:</div>
                    <div class="col-8 value"><?php echo htmlspecialchars($user_record['full_name'] ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-4 label">Phone:</div>
                    <div class="col-8 value"><?php echo htmlspecialchars($user_record['phone'] ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-4 label">Birth Date:</div>
                    <div class="col-8 value"><?php echo htmlspecialchars($user_record['birth_date'] ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-4 label">Age:</div>
                    <div class="col-8 value"><?php echo htmlspecialchars($user_record['age'] ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-4 label">Current Address:</div>
                    <div class="col-8 value"><?php echo htmlspecialchars($user_record['address'] ?? 'N/A'); ?></div>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="footer">
                Issued by the Federal Democratic Republic of Ethiopia Vital Event Registration Agency
                <br>Generated on: <?php echo date('F j, Y, g:i A T'); ?> <!-- 12:41 AM EAT, May 24, 2025 -->
            </div>
        </div>
        <div class="print-button">
            <button onclick="window.print()" class="btn btn-primary">Print Certificate</button>
        </div>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>