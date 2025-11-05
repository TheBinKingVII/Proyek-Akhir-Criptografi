<?php session_start();
require_once '../logic/session.php';
require_once '../logic/db.php';
// Jika sudah terdaftar nasabah, redirect ke dashboard
if (is_logged_in()) {
    if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
        $stmt->bind_param('i', $_SESSION['user']['id']);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            header('Location: dashboard.php');
            exit;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nasabah</title>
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
        .form-card {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            border: none;
        }
        .form-card .card-header {
            background: #667eea;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1.5rem;
        }
        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-submit {
            background: #667eea;
            border: none;
            padding: 0.75rem 2rem;
            transition: transform 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .form-section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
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
        .upload-area.dragover {
            border-color: #764ba2;
            background-color: #e8e8ff;
        }
        .upload-icon {
            font-size: 2.5rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .file-input {
            display: none;
        }
        .file-preview {
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
            display: none;
        }
        .file-preview.show {
            display: block;
        }
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px;
            background: white;
            border-radius: 5px;
            margin-bottom: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .file-item:last-child {
            margin-bottom: 0;
        }
        .file-info {
            display: flex;
            align-items: center;
            flex: 1;
        }
        .file-icon {
            font-size: 1.2rem;
            margin-right: 10px;
            color: #667eea;
        }
        .file-name {
            font-weight: 500;
            color: #495057;
            font-size: 0.9rem;
        }
        .file-size {
            color: #6c757d;
            font-size: 0.8rem;
            margin-left: 10px;
        }
        .btn-remove-file {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 5px;
        }
        .btn-remove-file:hover {
            color: #c82333;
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
                <h2 class="mb-0">Daftar Nasabah</h2>
                <small class="text-muted">Lengkapi data diri Anda sebagai nasabah</small>
            </div>
        </div>

        <!-- Form Tambah Nasabah -->
        <div class="row">
            <div class="col-md-12">
                <div class="card form-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Form Data Nasabah</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php
                        // Tampilkan pesan error jika ada
                        if (isset($_SESSION['add_nasabah_errors']) && !empty($_SESSION['add_nasabah_errors'])) {
                            echo '<div class="alert alert-danger" role="alert">';
                            echo '<i class="bi bi-exclamation-triangle-fill me-2"></i>';
                            echo '<ul class="mb-0">';
                            foreach ($_SESSION['add_nasabah_errors'] as $error) {
                                echo '<li>' . htmlspecialchars($error) . '</li>';
                            }
                            echo '</ul>';
                            echo '</div>';
                            unset($_SESSION['add_nasabah_errors']);
                        }
                        
                        // Tampilkan pesan sukses jika ada
                        if (isset($_SESSION['add_nasabah_success'])) {
                            echo '<div class="alert alert-success" role="alert">';
                            echo '<i class="bi bi-check-circle-fill me-2"></i>';
                            echo htmlspecialchars($_SESSION['add_nasabah_success']);
                            echo '</div>';
                            unset($_SESSION['add_nasabah_success']);
                        }
                        ?>
                        <form action="../logic/add_nasabah_process.php" method="POST" enctype="multipart/form-data" id="formAddNasabah">
                            <!-- Data Pribadi -->
                            <h6 class="form-section-title">
                                <i class="bi bi-person-fill me-2"></i>Data Pribadi
                            </h6>
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_lengkap" class="form-label">
                                        <i class="bi bi-person me-1"></i>Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" maxlength="100" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="nik" class="form-label">
                                        <i class="bi bi-card-text me-1"></i>NIK <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="nik" name="nik" placeholder="Masukkan NIK (16 digit)" maxlength="16" pattern="[0-9]{16}" required>
                                    <small class="text-muted">16 digit angka</small>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="tempat_lahir" class="form-label">
                                        <i class="bi bi-geo-alt me-1"></i>Tempat Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Masukkan tempat lahir" maxlength="50" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">
                                        <i class="bi bi-calendar me-1"></i>Tanggal Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="jenis_kelamin" class="form-label">
                                        <i class="bi bi-gender-ambiguous me-1"></i>Jenis Kelamin <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status_pernikahan" class="form-label">
                                        <i class="bi bi-heart me-1"></i>Status Pernikahan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="status_pernikahan" name="status_pernikahan" required>
                                        <option value="">Pilih Status</option>
                                        <option value="Belum Menikah">Belum Menikah</option>
                                        <option value="Menikah">Menikah</option>
                                        <option value="Cerai">Cerai</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Data Kontak -->
                            <h6 class="form-section-title mt-4">
                                <i class="bi bi-telephone-fill me-2"></i>Data Kontak
                            </h6>
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="no_telepon" class="form-label">
                                        <i class="bi bi-phone me-1"></i>No. Telepon <span class="text-danger">*</span>
                                    </label>
                                    <input type="tel" class="form-control" id="no_telepon" name="no_telepon" placeholder="08xxxxxxxxxx" pattern="[0-9]{10,13}" maxlength="13" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-1"></i>Email (mengikuti email akun) <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_SESSION['user']['email']) ? htmlspecialchars($_SESSION['user']['email']) : ''; ?>" readonly>
                                <small class="text-muted">Email diambil dari akun yang digunakan saat register/login</small>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <h6 class="form-section-title mt-4">
                                <i class="bi bi-house-door-fill me-2"></i>Alamat
                            </h6>
                            <div class="row mb-3">
                                <div class="col-md-12 mb-3">
                                    <label for="alamat" class="form-label">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Alamat Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" maxlength="300" required></textarea>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4 mb-3">
                                    <label for="provinsi" class="form-label">
                                        <i class="bi bi-map me-1"></i>Provinsi <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="provinsi" name="provinsi" placeholder="Masukkan provinsi" maxlength="50" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="kota" class="form-label">
                                        <i class="bi bi-building me-1"></i>Kota/Kabupaten <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="kota" name="kota" placeholder="Masukkan kota/kabupaten" maxlength="50" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="kode_pos" class="form-label">
                                        <i class="bi bi-pin-map me-1"></i>Kode Pos <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="kode_pos" name="kode_pos" placeholder="xxxxx" maxlength="5" pattern="[0-9]{5}" required>
                                </div>
                            </div>

                            <!-- Data Pekerjaan -->
                            <h6 class="form-section-title mt-4">
                                <i class="bi bi-briefcase-fill me-2"></i>Data Pekerjaan
                            </h6>
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="pekerjaan" class="form-label">
                                        <i class="bi bi-briefcase me-1"></i>Pekerjaan <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="pekerjaan" name="pekerjaan" placeholder="Masukkan pekerjaan" maxlength="60" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="pendapatan" class="form-label">
                                        <i class="bi bi-cash me-1"></i>Pendapatan per Bulan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="pendapatan" name="pendapatan" required>
                                        <option value="">Pilih Range Pendapatan</option>
                                        <option value="< 5 Juta">< 5 Juta</option>
                                        <option value="5 - 10 Juta">5 - 10 Juta</option>
                                        <option value="10 - 20 Juta">10 - 20 Juta</option>
                                        <option value="20 - 50 Juta">20 - 50 Juta</option>
                                        <option value="> 50 Juta">> 50 Juta</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Upload Dokumen -->
                            <h6 class="form-section-title mt-4">
                                <i class="bi bi-file-earmark-arrow-up-fill me-2"></i>Upload Dokumen
                            </h6>
                            
                            <!-- Upload KTP -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="bi bi-card-heading text-primary me-2"></i>KTP <span class="text-danger">*</span>
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileKtp').click()" 
                                     ondrop="handleDrop(event, 'ktp')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileKtp" name="file_ktp" class="file-input" 
                                           accept=".pdf,.jpg,.jpeg,.png" required onchange="handleFileSelect(this.files, 'ktp')">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk memilih file atau seret file di sini</h6>
                                    <p class="text-muted mb-0">
                                        <small>Format: PDF, JPG, PNG (Max: 5MB)</small>
                                    </p>
                                </div>
                                <div class="file-preview" id="filePreviewKtp">
                                    <div id="fileListKtp"></div>
                                </div>
                            </div>

                            <!-- Upload Kartu Keluarga -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="bi bi-people text-success me-2"></i>Kartu Keluarga <span class="text-danger">*</span>
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileKk').click()" 
                                     ondrop="handleDrop(event, 'kk')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileKk" name="file_kk" class="file-input" 
                                           accept=".pdf,.jpg,.jpeg,.png" required onchange="handleFileSelect(this.files, 'kk')">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk memilih file atau seret file di sini</h6>
                                    <p class="text-muted mb-0">
                                        <small>Format: PDF, JPG, PNG (Max: 5MB)</small>
                                    </p>
                                </div>
                                <div class="file-preview" id="filePreviewKk">
                                    <div id="fileListKk"></div>
                                </div>
                            </div>

                            <!-- Upload NPWP -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="bi bi-receipt text-warning me-2"></i>NPWP <span class="text-danger">*</span>
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileNpwp').click()" 
                                     ondrop="handleDrop(event, 'npwp')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileNpwp" name="file_npwp" class="file-input" 
                                           accept=".pdf,.jpg,.jpeg,.png" required onchange="handleFileSelect(this.files, 'npwp')">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk memilih file atau seret file di sini</h6>
                                    <p class="text-muted mb-0">
                                        <small>Format: PDF, JPG, PNG (Max: 5MB)</small>
                                    </p>
                                </div>
                                <div class="file-preview" id="filePreviewNpwp">
                                    <div id="fileListNpwp"></div>
                                </div>
                            </div>

                            <!-- Upload Foto -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="bi bi-image text-info me-2"></i>Pas Foto 3x4 <span class="text-danger">*</span>
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileFoto').click()" 
                                     ondrop="handleDrop(event, 'foto')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileFoto" name="file_foto" class="file-input" 
                                           accept=".jpg,.jpeg,.png" required onchange="handleFileSelect(this.files, 'foto')">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk memilih file atau seret file di sini</h6>
                                    <p class="text-muted mb-0">
                                        <small>Format: JPG, PNG (Max: 5MB)</small>
                                    </p>
                                </div>
                                <div class="file-preview" id="filePreviewFoto">
                                    <div id="fileListFoto"></div>
                                </div>
                            </div>

                            <!-- Upload Slip Gaji -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="bi bi-file-earmark-spreadsheet text-danger me-2"></i>Slip Gaji <span class="text-danger">*</span>
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileSlipGaji').click()" 
                                     ondrop="handleDrop(event, 'slip_gaji')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileSlipGaji" name="file_slip_gaji" class="file-input" 
                                           accept=".pdf,.jpg,.jpeg,.png" required onchange="handleFileSelect(this.files, 'slip_gaji')">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk memilih file atau seret file di sini</h6>
                                    <p class="text-muted mb-0">
                                        <small>Format: PDF, JPG, PNG (Max: 5MB)</small>
                                    </p>
                                </div>
                                <div class="file-preview" id="filePreviewSlipGaji">
                                    <div id="fileListSlipGaji"></div>
                                </div>
                            </div>

                            <!-- Upload Dokumen Lainnya (Opsional) -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-2">
                                    <i class="bi bi-file-earmark text-secondary me-2"></i>Dokumen Lainnya (Opsional)
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileLainnya').click()" 
                                     ondrop="handleDrop(event, 'lainnya')" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileLainnya" name="file_lainnya" class="file-input" 
                                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" onchange="handleFileSelect(this.files, 'lainnya')">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h6 class="mb-2">Klik untuk memilih file atau seret file di sini</h6>
                                    <p class="text-muted mb-0">
                                        <small>Format: PDF, JPG, PNG, DOC, DOCX (Max: 5MB)</small>
                                    </p>
                                </div>
                                <div class="file-preview" id="filePreviewLainnya">
                                    <div id="fileListLainnya"></div>
                                </div>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="reset" class="btn btn-outline-secondary" onclick="resetForm()">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-primary btn-submit text-white">
                                    <i class="bi bi-check-circle me-2"></i>Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <script>
        // Format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Get file icon
        function getFileIcon(fileName) {
            const ext = fileName.split('.').pop().toLowerCase();
            if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {
                return '<i class="bi bi-file-image file-icon"></i>';
            } else if (ext === 'pdf') {
                return '<i class="bi bi-file-pdf file-icon text-danger"></i>';
            } else if (['doc', 'docx'].includes(ext)) {
                return '<i class="bi bi-file-word file-icon text-primary"></i>';
            }
            return '<i class="bi bi-file-earmark file-icon"></i>';
        }

        // Mapping type ke ID yang benar
        const typeMapping = {
            'ktp': { fileList: 'fileListKtp', filePreview: 'filePreviewKtp', fileInput: 'fileKtp' },
            'kk': { fileList: 'fileListKk', filePreview: 'filePreviewKk', fileInput: 'fileKk' },
            'npwp': { fileList: 'fileListNpwp', filePreview: 'filePreviewNpwp', fileInput: 'fileNpwp' },
            'foto': { fileList: 'fileListFoto', filePreview: 'filePreviewFoto', fileInput: 'fileFoto' },
            'slip_gaji': { fileList: 'fileListSlipGaji', filePreview: 'filePreviewSlipGaji', fileInput: 'fileSlipGaji' },
            'lainnya': { fileList: 'fileListLainnya', filePreview: 'filePreviewLainnya', fileInput: 'fileLainnya' }
        };

        // Handle file select untuk setiap jenis dokumen
        function handleFileSelect(files, type) {
            const mapping = typeMapping[type];
            if (!mapping) return;
            
            const fileList = document.getElementById(mapping.fileList);
            const filePreview = document.getElementById(mapping.filePreview);
            if (!fileList || !filePreview) return;
            
            fileList.innerHTML = '';
            
            if (files.length > 0) {
                const file = files[0];
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item';
                fileItem.innerHTML = `
                    <div class="file-info">
                        ${getFileIcon(file.name)}
                        <div>
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${formatFileSize(file.size)}</div>
                        </div>
                    </div>
                    <button type="button" class="btn-remove-file" onclick="removeFile('${type}')">
                        <i class="bi bi-x-circle"></i>
                    </button>
                `;
                fileList.appendChild(fileItem);
                filePreview.classList.add('show');
            } else {
                filePreview.classList.remove('show');
            }
        }

        // Remove file berdasarkan jenis
        function removeFile(type) {
            const mapping = typeMapping[type];
            if (!mapping) return;
            
            const fileInput = document.getElementById(mapping.fileInput);
            const filePreview = document.getElementById(mapping.filePreview);
            if (fileInput && filePreview) {
                fileInput.value = '';
                filePreview.classList.remove('show');
                const fileList = document.getElementById(mapping.fileList);
                if (fileList) fileList.innerHTML = '';
            }
        }

        // Drag and drop handlers
        function handleDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.add('dragover');
        }

        function handleDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
        }

        function handleDrop(e, type) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const mapping = typeMapping[type];
                if (mapping) {
                    const fileInput = document.getElementById(mapping.fileInput);
                    if (fileInput) {
                        fileInput.files = files;
                        handleFileSelect(files, type);
                    }
                }
            }
        }

        // Reset form
        function resetForm() {
            document.getElementById('formAddNasabah').reset();
            // Reset semua preview file
            Object.keys(typeMapping).forEach(type => {
                removeFile(type);
            });
        }
    </script>
</body>
</html>

