<aside class="sidebar bg-light" id="sidebar" style="width: 250px; min-height: 100vh; position: fixed; left: 0; top: 0; border-right: 1px solid #dee2e6; padding: 20px; transition: all 0.3s;">
    <!-- Header Sidebar -->
    <div class="sidebar-header mb-4 text-center">
        <i class="bi bi-bank fs-2 text-primary"></i>
        <h4 class="mt-2 mb-0">Bank System</h4>
        <small class="text-muted">Admin Panel</small>
    </div>

    <!-- Menu Items -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link menu-item" href="add_nasabah.php">
                    <i class="bi bi-person-plus me-2"></i>
                    Tambah Nasabah
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item" href="upload_document.php">
                    <i class="bi bi-file-earmark-arrow-up me-2"></i>
                    Upload Dokumen
                </a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item" href="virtual_atm.php">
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
}

.menu-item {
    color: #495057;
    padding: 10px 15px;
    border-radius: 5px;
    transition: all 0.2s;
    text-decoration: none;
}

.menu-item:hover {
    background-color: #e9ecef;
    color: #667eea;
}

.menu-item.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.menu-item i {
    width: 20px;
}
</style>

