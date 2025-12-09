<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Account</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        input[type="text"] {
            padding: 10px;
            width: 300px;
        }

        input[type="submit"] {
            padding: 10px 15px;
        }
    </style>
</head>

<body>
    <form action="search.php" method="POST">
        <input type="text" name="search_query" placeholder="Enter name to search...">
        <input type="submit" value="Search">
    </form>

</body>

</html>