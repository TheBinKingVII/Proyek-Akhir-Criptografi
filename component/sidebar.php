<?php
// Mendapatkan nama file saat ini
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" id="sidebar" style="width: 250px; min-height: 100vh; position: fixed; left: 0; top: 0; border-right: 1px solid rgba(255, 255, 255, 0.2); padding: 20px; transition: all 0.3s;">
    <!-- Header Sidebar -->
    <div class="sidebar-header mb-4 text-center">
        <i class="bi bi-bank fs-2 text-white"></i>
        <h4 class="mt-2 mb-0">Bank System</h4>
        <small class="text-muted">Admin Panel</small>
    </div>

    <!-- Menu Items -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link menu-item <?php echo ($current_page == 'dashboard.php' || $current_page == 'index.php') ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item <?php echo ($current_page == 'add_nasabah.php') ? 'active' : ''; ?>" href="add_nasabah.php">
                    <i class="bi bi-person-plus me-2"></i>
                    Tambah Nasabah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item <?php echo ($current_page == 'upload_document.php') ? 'active' : ''; ?>" href="upload_document.php">
                    <i class="bi bi-file-earmark-arrow-up me-2"></i>
                    Upload Dokumen
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item <?php echo ($current_page == 'pelaporan.php') ? 'active' : ''; ?>" href="pelaporan.php">
                    <i class="bi bi-flag me-2"></i>
                    Pelaporan
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item <?php echo ($current_page == 'virtual_atm.php') ? 'active' : ''; ?>" href="virtual_atm.php">
                    <i class="bi bi-atm me-2"></i>
                    Virtual ATM
                </a>
            </li>
            
        </ul>
    </nav>

    <!-- Logout -->
    <div class="sidebar-footer position-absolute bottom-0 mb-4" style="width: calc(100% - 40px);">
        <a href="/Coba/features/auth/screens/login.php?logout=1" class="nav-link menu-item text-danger">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
        </a>
    </div>
</aside>

<style>
.sidebar {
    z-index: 1000;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white;
}

.sidebar-header {
    color: white;
}

.sidebar-header h4 {
    color: white !important;
}

.sidebar-header small.text-muted {
    color: rgba(255, 255, 255, 0.75) !important;
}

.sidebar .text-muted {
    color: rgba(255, 255, 255, 0.75) !important;
}

.menu-item {
    color: rgba(255, 255, 255, 0.9) !important;
    padding: 10px 15px;
    border-radius: 5px;
    transition: all 0.2s;
    text-decoration: none;
}

.menu-item:hover {
    background-color: rgba(255, 255, 255, 0.2) !important;
    color: white !important;
}

.menu-item.active {
    background: rgba(255, 255, 255, 0.3) !important;
    color: white !important;
}

.menu-item i {
    width: 20px;
}

.sidebar-footer .menu-item.text-danger {
    color: rgba(255, 255, 255, 0.9) !important;
}

.sidebar-footer .menu-item.text-danger:hover {
    background-color: rgba(255, 255, 255, 0.2) !important;
    color: white !important;
}
</style>

