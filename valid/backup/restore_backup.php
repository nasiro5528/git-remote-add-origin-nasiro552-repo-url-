<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restore User Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <h2>Restore User Data by ID</h2>
        <div class="mb-4">
            <h4>Enter User ID</h4>
            <input type="number" id="restoreUserId" class="form-control mb-2" placeholder="User ID">
            <button onclick="restoreUser()" class="btn btn-warning">Restore User</button>
            <div id="restoreStatus" class="mt-2"></div>
        </div>
    </div>

    <script>
        async function restoreUser() {
            const userId = document.getElementById('restoreUserId').value;
            const statusDiv = document.getElementById('restoreStatus');
            if (!userId) {
                statusDiv.innerHTML = `<div class="alert alert-danger">Please enter a User ID</div>`;
                return;
            }

            try {
                const response = await fetch('restore_user.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `id=${userId}`
                });
                const result = await response.json();
                if (result.success) {
                    statusDiv.innerHTML = `<div class="alert alert-success">${result.message}</div>`;
                } else {
                    statusDiv.innerHTML = `<div class="alert alert-danger">${result.error}</div>`;
                }
            } catch (error) {
                statusDiv.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>