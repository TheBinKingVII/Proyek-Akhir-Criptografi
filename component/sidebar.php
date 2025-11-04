<?php
// Mendapatkan nama file saat ini
$current_page = basename($_SERVER['PHP_SELF']);

// Session & DB untuk cek status nasabah
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$hasNasabah = false;
if (isset($_SESSION['user']['id'])) {
    // safe include db relative to this file
    $dbPath = __DIR__ . '/../logic/db.php';
    if (file_exists($dbPath)) {
        require_once $dbPath;
        if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
            $stmt->bind_param('i', $_SESSION['user']['id']);
            $stmt->execute();
            $stmt->store_result();
            $hasNasabah = $stmt->num_rows > 0;
            $stmt->close();
        }
    }
}
?>
<aside class="sidebar" id="sidebar" style="width: 250px; min-height: 100vh; position: fixed; left: 0; top: 0; border-right: 1px solid rgba(255, 255, 255, 0.2); padding: 20px; transition: all 0.3s;">
    <!-- Header Sidebar -->
    <div class="sidebar-header mb-4 text-center">
        <i class="bi bi-bank fs-2 text-white"></i>
        <h4 class="mt-2 mb-0">Bank System</h4>
        <small class="text-muted">Portal Nasabah</small>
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
            <?php if (!$hasNasabah): ?>
                <li class="nav-item mb-2">
                    <a class="nav-link menu-item <?php echo ($current_page == 'add_nasabah.php') ? 'active' : ''; ?>" href="add_nasabah.php">
                        <i class="bi bi-person-plus me-2"></i>
                        Daftar Nasabah
                    </a>
                </li>
            <?php endif; ?>
            <li class="nav-item mb-2">
                <a class="nav-link menu-item <?php echo ($current_page == 'pelaporan.php') ? 'active' : ''; ?>" href="pelaporan.php">
                    <i class="bi bi-flag me-2"></i>
                    Pelaporan
                </a>
            </li>
            <?php 
            // Cek apakah sudah download virtual identity
            $hasIdentity = false;
            if ($hasNasabah && isset($_SESSION['user']['id'])) {
                if ($stmt = $mysqli->prepare('SELECT id FROM identity_card WHERE user_id = ? LIMIT 1')) {
                    $stmt->bind_param('i', $_SESSION['user']['id']);
                    $stmt->execute();
                    $stmt->store_result();
                    $hasIdentity = $stmt->num_rows > 0;
                    $stmt->close();
                }
            }
            if ($hasNasabah && !$hasIdentity): ?>
                <li class="nav-item mb-2">
                    <a class="nav-link menu-item <?php echo ($current_page == 'virtual_identity.php') ? 'active' : ''; ?>" href="virtual_identity.php">
                        <i class="bi bi-person-vcard me-2"></i>
                        Virtual Identity
                    </a>
                </li>
            <?php endif; ?>
            
        </ul>
    </nav>

    <!-- Logout -->
    <div class="sidebar-footer position-absolute bottom-0 mb-4" style="width: calc(100% - 40px);">
        <a href="../logic/logout.php" class="nav-link menu-item text-danger">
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

