<?php
session_start();
require_once '../logic/session.php';
require_once '../logic/db.php';
require_once '../logic/encryption.php';
$safeDecryptDefined = function_exists('safeDecrypt');
if (!$safeDecryptDefined) {
    function safeDecrypt(?string $val): string {
        if ($val === null || $val === '') return '';
        try {
            return decrypt3DES($val);
        } catch (Exception $e) {
            return '';
        }
    }
}

// Dekripsi dengan fallback ke nilai asli jika dekripsi kosong
if (!function_exists('safeDecryptOrRaw')) {
    function safeDecryptOrRaw(?string $raw): string {
        $raw = $raw ?? '';
        $dec = safeDecrypt($raw);
        if ($dec !== '') return $dec;
        return $raw; // fallback tampilkan nilai asli jika ada
    }
}

// Normalisasi NIK: coba dekripsi, jika hasil 16 digit gunakan itu; jika tidak, gunakan nilai asli jika 16 digit
// normalizeNik tidak diperlukan lagi; kita gunakan dekripsi biasa dengan fallback

// Pastikan user login
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

// Jika user sudah nasabah tapi sesi belum verifikasi identity, paksa verifikasi dulu
$needsVerify = false; $hasNasabah = false;
if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $stmt->store_result();
    $hasNasabah = $stmt->num_rows > 0;
    $stmt->close();
}
if ($hasNasabah && empty($_SESSION['identity_verified'])) {
    header('Location: verify_identity.php');
    exit;
}

// Ambil data nasabah milik user (jika ada)
$nasabah = null;
if ($stmt = $mysqli->prepare('SELECT id, nama_lengkap, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, status_pernikahan, no_telepon, email, alamat, provinsi, kota, kode_pos, pekerjaan, pendapatan, created_at FROM nasabah WHERE created_by = ? ORDER BY id DESC LIMIT 1')) {
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($row) {
        $nasabah = [ 'id' => (int)$row['id'] ];
        // Dekripsi per field agar robust
        $nasabah['nama_lengkap'] = safeDecrypt($row['nama_lengkap']);
        // NIK didekripsi seperti field lain
        $nasabah['nik'] = safeDecrypt($row['nik']);
        $nasabah['tempat_lahir'] = safeDecrypt($row['tempat_lahir']);
        $nasabah['tanggal_lahir'] = $row['tanggal_lahir'];
        $nasabah['jenis_kelamin'] = $row['jenis_kelamin'];
        $nasabah['status_pernikahan'] = $row['status_pernikahan'];
        $nasabah['no_telepon'] = safeDecrypt($row['no_telepon']);
        $nasabah['email'] = safeDecrypt($row['email']);
        $nasabah['alamat'] = safeDecrypt($row['alamat']);
        $nasabah['provinsi'] = safeDecrypt($row['provinsi']);
        $nasabah['kota'] = safeDecrypt($row['kota']);
        $nasabah['kode_pos'] = $row['kode_pos'];
        $nasabah['pekerjaan'] = safeDecrypt($row['pekerjaan']);
        $nasabah['pendapatan'] = $row['pendapatan'];
        $nasabah['created_at'] = $row['created_at'];
    }
}
?>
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
                <small class="text-muted">Selamat datang, <?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></small>
            </div>
        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-avatar">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="text-center">
                <h3 class="mb-2"><?php echo htmlspecialchars($nasabah['nama_lengkap'] ?? ($user['full_name'] ?? $user['username'])); ?></h3>
                <p class="mb-1 opacity-75">Nasabah</p>
                <p class="mb-0 opacity-75"><i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($nasabah['email'] ?? $user['email']); ?></p>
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
                                        <?php echo htmlspecialchars($nasabah['nama_lengkap'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-card-text me-2"></i>NIK
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['nik'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-gender-ambiguous me-2"></i>Jenis Kelamin
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['jenis_kelamin'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-calendar me-2"></i>Tanggal Lahir
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['tanggal_lahir'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-heart me-2"></i>Status Pernikahan
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['status_pernikahan'] ?? '-'); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-envelope me-2"></i>Email
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['email'] ?? $user['email']); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-phone me-2"></i>No. Telepon
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['no_telepon'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-geo-alt-fill me-2"></i>Alamat
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars(($nasabah['alamat'] ?? '-') . (isset($nasabah['kota']) ? ', ' . $nasabah['kota'] : '') . (isset($nasabah['provinsi']) ? ', ' . $nasabah['provinsi'] : '') . (isset($nasabah['kode_pos']) ? ' ' . $nasabah['kode_pos'] : '')); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-briefcase me-2"></i>Pekerjaan
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars($nasabah['pekerjaan'] ?? '-'); ?>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="bi bi-calendar-check me-2"></i>Bergabung Sejak
                                    </div>
                                    <div class="info-value">
                                        <?php echo htmlspecialchars(isset($nasabah['created_at']) ? date('d M Y', strtotime($nasabah['created_at'])) : '-'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if (!empty($nasabah) && !empty($nasabah['id'])): ?>
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card dashboard-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-folder-symlink-fill me-2"></i>Dokumen Saya</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $docs = [];
                        if ($stmt = $mysqli->prepare('SELECT id, jenis, file_name, file_size, mime_type, created_at FROM dokumen WHERE nasabah_id = ? ORDER BY id DESC')) {
                            $stmt->bind_param('i', $nasabah['id']);
                            $stmt->execute();
                            $res = $stmt->get_result();
                            while ($row = $res->fetch_assoc()) { $docs[] = $row; }
                            $stmt->close();
                        }
                        ?>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3">Jenis</th>
                                        <th>Nama File</th>
                                        <th>Ukuran</th>
                                        <th>Tanggal</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($docs)): ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada dokumen</td></tr>
                                <?php else: foreach ($docs as $d): ?>
                                    <tr>
                                        <td class="px-3 text-uppercase fw-semibold"><?php echo htmlspecialchars($d['jenis']); ?></td>
                                        <td><?php echo htmlspecialchars($d['file_name']); ?></td>
                                        <td><?php echo number_format((int)$d['file_size'] / 1024, 2); ?> KB</td>
                                        <td><?php echo htmlspecialchars(date('d M Y H:i', strtotime($d['created_at']))); ?></td>
                                        <td class="text-end pe-3">
                                            <a class="btn btn-sm btn-outline-primary me-2" target="_blank" href="../logic/download_document.php?id=<?php echo (int)$d['id']; ?>&mode=inline">
                                                <i class="bi bi-eye me-1"></i>Lihat
                                            </a>
                                            <a class="btn btn-sm btn-primary text-white" href="../logic/download_document.php?id=<?php echo (int)$d['id']; ?>&mode=attachment">
                                                <i class="bi bi-download me-1"></i>Unduh
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

