<?php
// Database connection
$host = 'localhost';
$db = 'radius';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the table choice and search term from user input
$table = isset($_POST['table']) ? $_POST['table'] : '';
$searchTerm = isset($_POST['searchTerm']) ? $_POST['searchTerm'] : '';

// Validate table choice
$tables = ['account', 'users', 'task'];
if (!in_array($table, $tables)) {
    die("Invalid table selection.");
}

// Prepare the SQL query
$sql = "";
if ($table === 'account') {
    $sql = "SELECT * FROM account WHERE account_name LIKE ?";
} elseif ($table === 'users') {
    $sql = "SELECT * FROM users WHERE username LIKE ?";
} elseif ($table === 'task') {
    $sql = "SELECT * FROM task WHERE task_name LIKE ?";
}

$stmt = $conn->prepare($sql);
$searchTerm = "%{$searchTerm}%"; // Use wildcards for partial matching
$stmt->bind_param('s', $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Fetch and display results
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<pre>" . print_r($row, true) . "</pre>";
    }
} else {
    echo "No results found.";
}

// Close connections
$stmt->close();
$conn->close();
?>

<!-- HTML Form for user input -->
<form method="POST">
    <label>Select Table:</label><br>
    <input type="radio" name="table" value="account" id="account" required>
    <label for="account">Account</label><br>

    <input type="radio" name="table" value="users" id="users">
    <label for="users">Users</label><br>

    <input type="radio" name="table" value="task" id="task">
    <label for="task">Task</label><br>

    <br>
    <label for="searchTerm">Search Term:</label>
    <input type="text" name="searchTerm" id="searchTerm" required>
    <br>
    <input type="submit" value="Search">
</form>