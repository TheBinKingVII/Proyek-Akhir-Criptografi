<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
require_once '../logic/session.php';
require_once '../logic/db.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }

// Jika user sudah nasabah, wajib verifikasi identity sebelum akses
$hasNasabah = false;
if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $stmt->bind_param('i', $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->store_result();
    $hasNasabah = $stmt->num_rows > 0;
    $stmt->close();
}
if ($hasNasabah && empty($_SESSION['identity_verified'])) {
    header('Location: verify_identity.php');
    exit;
}

// Cek apakah user sudah punya pelaporan
require_once '../logic/encryption.php';
$pelaporan = null;
$stmt = $mysqli->prepare('SELECT id, judul, deskripsi, file_path, file_name, created_at FROM pelaporan WHERE created_by = ? LIMIT 1');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $superKey = $_SESSION['user']['email'] ?? ($_SESSION['user']['username'] ?? 'khatorbank');
    try {
        $pelaporan = [
            'id' => $row['id'],
            'judul' => decryptSuperCaesarRc4($row['judul'], $superKey),
            'deskripsi' => decryptSuperCaesarRc4($row['deskripsi'], $superKey),
            'file_path' => $row['file_path'],
            'file_original' => $row['file_name'],
            'created_at' => $row['created_at']
        ];
    } catch (Throwable $e) {
        $pelaporan = null; // jika dekripsi gagal, anggap belum ada
    }
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelaporan</title>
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
        .report-card {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            border: none;
        }
        .report-card .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1.5rem;
        }
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            background-color: #f8f9ff;
            transition: all 0.3s;
            cursor: pointer;
        }
        .upload-area:hover {
            border-color: #764ba2;
            background-color: #f0f0ff;
        }
        .upload-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .file-input {
            display: none;
        }
        .file-name {
            margin-top: 10px;
            color: #6c757d;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.75rem 2rem;
            transition: transform 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
    <script>
        function triggerFile() {
            document.getElementById('dokumenPelaporan').click();
        }
        function onFileChange(e) {
            const file = e.files && e.files[0];
            const label = document.getElementById('fileName');
            if (file) {
                label.textContent = file.name;
            } else {
                label.textContent = 'Belum ada file dipilih';
            }
        }
    </script>
    
</head>
<body>
    <!-- Include Sidebar -->
    <?php include '../component/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Pelaporan</h2>
                <small class="text-muted">Buat laporan dan unggah dokumen pendukung</small>
            </div>
        </div>

        <?php if (!empty($_SESSION['pelaporan_success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($_SESSION['pelaporan_success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['pelaporan_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['pelaporan_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($_SESSION['pelaporan_error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['pelaporan_error']); ?>
        <?php endif; ?>

        <?php if ($pelaporan !== null): ?>
            <!-- Detail Pelaporan (Sudah Submit) -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card report-card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-file-text-fill me-2"></i>Detail Pelaporan Anda</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>Anda sudah mengirim pelaporan. Setiap user hanya dapat mengirim pelaporan sekali.
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">Judul Pelaporan</label>
                                <div class="p-3 bg-light rounded">
                                    <h5 class="mb-0"><?= htmlspecialchars($pelaporan['judul']); ?></h5>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">Deskripsi</label>
                                <div class="p-3 bg-light rounded">
                                    <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($pelaporan['deskripsi']); ?></p>
                                </div>
                            </div>

                            <?php if (!empty($pelaporan['file_path']) && !empty($pelaporan['file_original'])): ?>
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-muted">Dokumen Pelaporan</label>
                                    <div class="p-3 bg-light rounded d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="bi bi-paperclip me-2"></i>
                                            <span><?= htmlspecialchars($pelaporan['file_original']); ?></span>
                                        </div>
                                        <a href="../logic/download_pelaporan.php?id=<?= $pelaporan['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-download me-2"></i>Unduh Dokumen
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="mb-0">
                                <label class="form-label fw-bold text-muted">Tanggal Pengajuan</label>
                                <div class="p-3 bg-light rounded">
                                    <i class="bi bi-calendar me-2"></i>
                                    <?= date('d F Y, H:i', strtotime($pelaporan['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Form Pelaporan (Belum Submit) -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card report-card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-flag-fill me-2"></i>Form Pelaporan</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="../logic/pelaporan_process.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="judul" class="form-label">
                                        <i class="bi bi-type me-1"></i>Judul Pelaporan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul pelaporan" required>
                                </div>

                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">
                                        <i class="bi bi-card-text me-1"></i>Deskripsi <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6" placeholder="Jelaskan detail pelaporan Anda" required></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold mb-2">
                                        <i class="bi bi-paperclip me-2"></i>Upload Dokumen Pelaporan <span class="text-danger">*</span>
                                    </label>
                                    <div class="upload-area" onclick="triggerFile()">
                                        <input type="file" id="dokumenPelaporan" name="dokumen" class="file-input" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required onchange="onFileChange(this)">
                                        <div class="upload-icon">
                                            <i class="bi bi-cloud-upload"></i>
                                        </div>
                                        <h6 class="mb-2">Klik untuk memilih file</h6>
                                        <p class="text-muted mb-0"><small>Format yang didukung: PDF, JPG, PNG, DOC, DOCX (Max: 10MB)</small></p>
                                        <div class="file-name" id="fileName">Belum ada file dipilih</div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-submit text-white">
                                        <i class="bi bi-send-fill me-2"></i>Kirim Laporan
                                    </button>
                                </div>
                            </form>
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


