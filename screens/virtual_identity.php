<?php
session_start();
require_once '../logic/session.php';
require_once '../logic/db.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

// Hanya tampil jika sudah jadi nasabah
$hasNasabah = false;
if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $stmt->bind_param('i', $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->store_result();
    $hasNasabah = $stmt->num_rows > 0;
    $stmt->close();
}
if (!$hasNasabah) { header('Location: add_nasabah.php'); exit; }

// Cek apakah sudah pernah diunduh
$already = false;
if ($stmt = $mysqli->prepare('SELECT id FROM identity_card WHERE user_id = ? LIMIT 1')) {
    $stmt->bind_param('i', $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->store_result();
    $already = $stmt->num_rows > 0;
    $stmt->close();
}

// Siapkan data pratinjau
$username = $_SESSION['user']['username'] ?? '';
$argonHash = $username !== '' ? password_hash($username, PASSWORD_ARGON2ID) : '';
$assetUrl = '../assets/' . rawurlencode('Khator_id - Edited.png');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Identity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .card-vi .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    </style>
</head>
<body>
    <?php include '../component/sidebar.php'; ?>
    <main class="main-content">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <div class="card card-vi">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-image me-2"></i>Pratinjau Kartu</h5>
                    </div>
                    <div class="card-body text-center">
                        <img src="<?= $assetUrl ?>" alt="Khator Virtual ID" class="img-fluid rounded shadow-sm" style="max-height:420px; object-fit:contain;">
                        <div class="form-text mt-2">Gambar dasar yang akan disisipi data.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card card-vi">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Teks yang Akan Disisipkan</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Sistem akan menyisipkan <strong>hash Argon2id</strong> dari username Anda ke dalam gambar menggunakan teknik steganografi (LSB). Unduhan hanya dapat dilakukan <strong>sekali</strong> per akun.</p>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($username) ?>" readonly>
                            <div class="form-text">Username diambil dari akun yang sedang login.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hash (pratinjau)</label>
                            <textarea class="form-control" rows="4" readonly><?= htmlspecialchars($argonHash) ?></textarea>
                            <div class="form-text">Ini adalah data yang akan disisipkan ke dalam gambar.</div>
                        </div>
                        <?php if ($already): ?>
                            <div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Anda sudah mengunduh Virtual Identity. Tidak dapat mengunduh ulang.</div>
                            <a href="dashboard.php" class="btn btn-outline-primary"><i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard</a>
                        <?php else: ?>
                            <a href="../logic/identity_download.php" class="btn btn-primary text-white">
                                <i class="bi bi-download me-2"></i>Generate & Unduh Virtual Identity
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


