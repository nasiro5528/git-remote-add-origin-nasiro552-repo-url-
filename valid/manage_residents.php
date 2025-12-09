<?php
// Database connection
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "radius"; // Replace with your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from users table
$sql = "SELECT id, full_name, phone, status, created FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Residents</title>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script>
        function checkEditStatus(status) {
            if (status === 'inactive') {
                alert("Sorry! Editing is not allowed now.");
                return false; // Prevent edit action
            }
            return true; // Allow edit action
        }
    </script>
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">Manage Residents</h1>
        <a style="background-color:green;" href="register.php" class="btn btn-primary mb-3">Add New Resident</a>
        <a href="staff_home.php" class="btn btn-danger btn-lg mb-3" style=" margin-right:0; border-radius: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); transition: background 0.3s;">
            <i class="fas fa-arrow-left"></i> <-Back
                </a>
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo $row['full_name']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td><?php echo $row['status']; ?></td>
                                    <td><?php echo $row['created']; ?></td>
                                    <td>
                                        <a style="background-color:green; padding:5px; font-weight:600; width:4em; color:white;"
                                            href="editreside.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-warning btn-sm"
                                            onclick="return checkEditStatus('<?php echo $row['status']; ?>');">Edit</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No residents found.</td>

                            <?php endif; ?>
                    </tbody>
                </table>
    </div>
    </tr>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

<?php
$conn->close();
?>