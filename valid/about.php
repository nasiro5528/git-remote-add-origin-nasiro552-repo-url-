<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropdown Menu</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #fff;
            border-radius: 10px;
            list-style: none;
            padding: 5px 0;
            margin: 0;
            border: 1px solid #ccc;
            min-width: 150px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .dropdown-content a {
            display: block;
            padding: 8px 16px;
            color: #333;
            text-decoration: none;
        }
        .dropdown-content a:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

    <ul>
        <li class="dropdown">
            <a href="#" style="text-decoration: none; color: #222; padding: 8px 12px; margin-top: 100px;">About ▾</a>
            <ul class="dropdown-content">
                <li><a href="Culture.php">Culture</a></li>
                <li><a href="Office.php">Offices</a></li>
                <li><a href="location.php">Locations</a></li>
                <li><a href="History.php">History</a></li>
            </ul>
        </li>
    </ul>

    <script>
        const dropdown = document.querySelector('.dropdown');
        const dropdownContent = document.querySelector('.dropdown-content');

        dropdown.addEventListener('click', (e) => {
            e.preventDefault();
            dropdownContent.style.display = dropdownContent.style.display === 'block' ? 'none' : 'block';
        });

        window.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) {
                dropdownContent.style.display = 'none';
            }
        });
    </script>

</body>
</html>