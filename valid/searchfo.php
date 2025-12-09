<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Search Users</h2>
        <form id="searchForm" method="GET" action="search.php">
            <div class="mb-3">
                <label for="query" class="form-label">Search Term</label>
                <input type="text" class="form-control" id="query" name="query" placeholder="Enter ID, name, age, role, or gender">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
        <div id="results" class="mt-4"></div>
    </div>

    <script>
        document.getElementById('searchForm').addEventListener('submit', async function(event) {
            event.preventDefault();
            const query = document.getElementById('query').value.trim();
            if (!query) {
                document.getElementById('results').innerHTML = '<div class="alert alert-warning">Please enter a search term.</div>';
                return;
            }

            try {
                const response = await fetch(`search.php?query=${encodeURIComponent(query)}`);
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                const data = await response.json();

                if (data.error) {
                    document.getElementById('results').innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                } else if (data.message) {
                    document.getElementById('results').innerHTML = `<div class="alert alert-info">${data.message}</div>`;
                } else {
                    let html = '<table class="table table-bordered"><thead><tr><th>ID</th><th>Full Name</th><th>Age</th><th>Role</th><th>Gender</th></tr></thead><tbody>';
                    data.forEach(row => {
                        html += `<tr><td>${row.id}</td><td>${row.full_name}</td><td>${row.age}</td><td>${row.role}</td><td>${row.gender}</td></tr>`;
                    });
                    html += '</tbody></table>';
                    document.getElementById('results').innerHTML = html;
                }
            } catch (error) {
                document.getElementById('results').innerHTML = `<div class="alert alert-danger">An error occurred while fetching results: ${error.message}</div>`;
            }
        });
    </script>
</body>

</html>