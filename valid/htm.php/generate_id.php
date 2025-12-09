<?php
$name = htmlspecialchars($_POST['name']);
$id_number = htmlspecialchars($_POST['id_number']);
$address = htmlspecialchars($_POST['address']);
$dob = htmlspecialchars($_POST['dob']);
$nationality = htmlspecialchars($_POST['nationality']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Resident ID Card</title>
    <style>
        .id-card {
            width: 350px;
            padding: 20px;
            margin: 50px auto;
            background: rgba(12, 1, 3, 0.49);
            border-radius: 10px;
            border: 2px solid #333;
            box-shadow: 0 0 10px rgba(6, 206, 113, 0.2);
            font-family: Arial, sans-serif;
            color: white;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;

        }

        .photo {
            width: 100px;

            height: 100px;
            background: #ccc;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .info {
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="id-card">
        <div class="header">
            <h2>Resident Identity Card</h2>
            <div class="photo">Photo</div>
        </div>
        <div class="info">
            <strong>Name:</strong> <?php echo $name; ?><br>
            <strong>ID Number:</strong> <?php echo $id_number; ?><br>
            <strong>Date of Birth:</strong> <?php echo $dob; ?><br>
            <strong>Nationality:</strong> <?php echo $nationality; ?><br>
            <strong>Address:</strong> <?php echo $address; ?><br>
        </div>
    </div>
</body>

</html>