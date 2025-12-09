<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed Report</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center">Feed Report</h1>

        <!-- Report Submission Form -->
        <form class="report-form" method="POST" action="">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" class="form-control" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control" required>

            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" class="form-control" required>

            <label for="suggestions">Suggestions:</label>
            <textarea id="suggestions" name="suggestions" rows="4" class="form-control" required></textarea>

            <button type="submit" name="submit" class="btn btn-primary mt-3">Submit Report</button>
        </form>

        <?php
        // Database connection
        $servername = "localhost";
        $username = "root"; // Replace with your database username
        $password = ""; // Replace with your database password
        $dbname = "radius";

        // Create connection
        $conn = mysqli_connect($servername, $username, $password, $dbname);

        // Check connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Handle form submission
        if (isset($_POST['submit'])) {
            $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $phone = mysqli_real_escape_string($conn, $_POST['phone']);
            $suggestions = mysqli_real_escape_string($conn, $_POST['suggestions']);
            $created_date = date('Y-m-d H:i:s');

            // Check for existing submissions from the same email and phone within the last 24 hours
            $query = "SELECT COUNT(*) as count FROM report 
                      WHERE email = '$email' AND phone = '$phone' 
                      AND created_date >= DATE_SUB(NOW(), INTERVAL 1 DAY)";
            $result = mysqli_query($conn, $query);
            $row = mysqli_fetch_assoc($result);

            if ($row['count'] >= 2) {
                echo "<div class='alert alert-danger'>Only two submissions per day are allowed.</div>";
            } else {
                // Insert data into report table
                $insert_query = "INSERT INTO report (full_name, email, phone, suggestions, created_date) 
                                 VALUES ('$full_name', '$email', '$phone', '$suggestions', '$created_date')";
                if (mysqli_query($conn, $insert_query)) {
                    echo "<div class='alert alert-success'>Report submitted successfully!</div>";
                } else {
                    echo "<div class='alert alert-danger'>Error: " . htmlspecialchars(mysqli_error($conn)) . "</div>";
                }
            }
        }

        // Close the database connection
        mysqli_close($conn);
        ?>
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>