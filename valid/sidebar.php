<div class="sidebar" id="sidebar">
    <div class="sidebar-menu">
        <div class="menu-title">
            <h4 class="m-3">Admin </h4>
        </div>
        <button class="btn" id="toggleSidebar" aria-label="Toggle sidebar menu">
            <i class="fas fa-bars"></i>
        </button>
        <a href="admin_home.php" class="active">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="manage_users.php">
            <i class="bi bi-people"></i>
            <span>Manage Users</span>
        </a>
        <a href="notification.php">
            <i class="bi bi-bell"></i>
            <span>Notifications</span>
            <span class="badge bg-danger"><?php echo $pendingCount; ?></span>
        </a>
        <a href="selectusr.php">
            <i class="bi bi-person-lines-fill"></i>
            <span>Users Info</span>
        </a>
        <a href="setting.php">
            <i class="bi bi-plus-circle"></i>
            <span>Setting</span>
        </a>
        <a href="amaaf.php">
            <i class="bi bi-person-lines-fill"></i>
            <span>Back Up File</span>
        </a>
        <a href="searchfo.php">
            <i class="bi bi-search"></i>
            <span>Search</span>
        </a>
        <a href="logout.php" class="mt-auto">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<style>
.sidebar {
    width: 250px;
    height: 100vh;
    background: #2c3e50;
    color: white;
    position: fixed;
    transition: all 0.3s;
    z-index: 1000;
    overflow: hidden;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar-menu a {
    color: #ecf0f1;
    text-decoration: none;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    border-radius: 4px;
    margin: 5px 15px;
    transition: all 0.2s;
    white-space: nowrap;
}

.sidebar-menu a:hover,
.sidebar-menu a.active {
    background: rgba(255, 255, 255, 0.1);
}

#toggleSidebar {
    position: absolute;
    right: 20px;
    top: 20px;
    background: #2c3e50;
    border: 2px solid white;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 1001;
}

#toggleSidebar:hover {
    background: #3498db;
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleSidebar = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        toggleSidebar.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');

            const icon = this.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-chevron-right');
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-bars');
            }
        });

        function checkScreenSize() {
            if (window.innerWidth <= 768) {
                sidebar.classList.add('collapsed');
                const icon = toggleSidebar.querySelector('i');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-chevron-right');
            } else {
                sidebar.classList.remove('collapsed');
                const icon = toggleSidebar.querySelector('i');
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-bars');
            }
        }

        checkScreenSize();
        window.addEventListener('resize', checkScreenSize);
    });
</script>