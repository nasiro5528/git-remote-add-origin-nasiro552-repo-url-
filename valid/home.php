<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .home-container {
            text-align: center;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .home-container h1 {
            color: #333;
        }

        .home-container a {
            display: inline-block;
            margin-top: 1rem;
            text-decoration: none;
            color: #5cb85c;
        }
    </style>
</head>

<body>
    <div class="home-container">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
        <a href="logout.php">Logout</a>
    </div>
</body>

</html>