<div class="admin-header">
    <h2 class="m-0">Admin Dashboard</h2>
    <div class="text-end">
        <span class="me-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <span class="badge bg-light text-dark">Admin</span>
    </div>
</div>

<style>
    .admin-header {
        position: sticky;
        top: 0;
        z-index: 999;
        background: #343a40;
        color: white;
        padding: 15px 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>

<script>
    // No additional JavaScript needed for the header
</script>