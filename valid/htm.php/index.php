<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Resident ID Card Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background-color: rgb(226, 248, 22);
        }

        form {
            background: rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 10px;
            width: 300px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        input,
        select {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px;
            background: hsla(61, 100.00%, 50.00%, 0.38);
            color: red;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <h2 style="text-align:center;">Resident ID Card Generator</h2>
    <form action="generate_id.php" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="id_number" placeholder="ID Number" required>
        <input type="text" name="address" placeholder="Address" required>
        <input type="text" name="dob" placeholder="Date of Birth (YYYY-MM-DD)" required>
        <input type="text" name="nationality" placeholder="Nationality" required>
        <button type="submit">Generate ID Card</button>
    </form>
</body>

</html>