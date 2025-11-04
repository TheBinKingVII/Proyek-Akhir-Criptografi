<?php
session_start();
require_once '../logic/session.php';
require_once '../logic/db.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

// Jika sudah verifikasi pada sesi ini, langsung ke dashboard
if (!empty($_SESSION['identity_verified'])) {
    header('Location: dashboard.php');
    exit;
}

// Pastikan user adalah nasabah
$hasNasabah = false;
if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $stmt->bind_param('i', $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->store_result();
    $hasNasabah = $stmt->num_rows > 0;
    $stmt->close();
}
if (!$hasNasabah) { header('Location: add_nasabah.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Virtual Identity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .main-content { margin-left: 250px; padding: 30px; min-height: 100vh; }
        .card-vi .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .upload-area { border: 2px dashed #667eea; border-radius: 10px; padding: 24px; text-align:center; background:#f8f9ff }
    </style>
</head>
<body>
    <?php include '../component/sidebar.php'; ?>
    <div class="main-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card card-vi shadow-sm">
                        <div class="card-header"><i class="bi bi-shield-check me-2"></i>Verifikasi Virtual Identity</div>
                        <div class="card-body">
                            <p class="text-muted">Silakan unggah file <strong>Virtual Identity (PNG)</strong> yang telah Anda unduh sebelumnya. Sistem akan memverifikasi bahwa data di dalam gambar cocok dengan akun Anda. Jika tidak cocok, akun akan otomatis keluar.</p>

                            <?php if (!empty($_SESSION['vi_error'])): ?>
                                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['vi_error']); ?></div>
                                <?php unset($_SESSION['vi_error']); ?>
                            <?php endif; ?>

                            <form action="../logic/identity_verify.php" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Unggah File PNG</label>
                                    <div class="upload-area" onclick="document.getElementById('vi_file').click()">
                                        <i class="bi bi-upload" style="font-size:2rem;"></i>
                                        <div>Pilih file atau seret ke sini</div>
                                        <input type="file" id="vi_file" name="vi_file" accept="image/png" class="form-control" style="display:none" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle me-2"></i>Verifikasi & Masuk</button>
                                <a href="../logic/logout.php" class="btn btn-outline-secondary ms-2">Keluar</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


