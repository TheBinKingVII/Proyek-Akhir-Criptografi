<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }
        .dashboard-card {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            border: none;
            transition: transform 0.2s;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .dashboard-card .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1.5rem;
        }
        .profile-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            margin: 0 auto 1.5rem;
            border: 4px solid rgba(255, 255, 255, 0.3);
        }
        .info-item {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #667eea;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .info-value {
            color: #495057;
            font-size: 1rem;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: all 0.3s;
        }
        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }
        .stat-icon.primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-icon.success {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            color: white;
        }
        .stat-icon.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stat-icon.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Include Sidebar -->
    <?php include '../component/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Dashboard</h2>
                <small class="text-muted">Selamat datang di sistem bank</small>
            </div>
        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-avatar">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="text-center">
                <h3 class="mb-2">John Doe</h3>
                <p class="mb-1 opacity-75">Admin Bank</p>
                <p class="mb-0 opacity-75"><i class="bi bi-envelope me-1"></i>john.doe@bank.com</p>
            </div>
        </div>

        <!-- Identitas User Card -->
        <div class="row">
            <div class="col-md-12">
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-badge-fill me-2"></i>Identitas User</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-person-fill me-2"></i>Nama Lengkap
                                    </div>
                                    <div class="info-value">
                                        John Doe
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-card-text me-2"></i>NIK
                                    </div>
                                    <div class="info-value">
                                        1234567890123456
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-gender-ambiguous me-2"></i>Jenis Kelamin
                                    </div>
                                    <div class="info-value">
                                        Laki-laki
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-calendar me-2"></i>Tanggal Lahir
                                    </div>
                                    <div class="info-value">
                                        15 Januari 1990
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-heart me-2"></i>Status Pernikahan
                                    </div>
                                    <div class="info-value">
                                        Menikah
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-envelope me-2"></i>Email
                                    </div>
                                    <div class="info-value">
                                        john.doe@bank.com
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-phone me-2"></i>No. Telepon
                                    </div>
                                    <div class="info-value">
                                        081234567890
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-geo-alt-fill me-2"></i>Alamat
                                    </div>
                                    <div class="info-value">
                                        Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10220
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-briefcase me-2"></i>Pekerjaan
                                    </div>
                                    <div class="info-value">
                                        Admin Bank
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-calendar-check me-2"></i>Bergabung Sejak
                                    </div>
                                    <div class="info-value">
                                        01 Januari 2020
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

