<?php
session_start();
require_once '../logic/session.php';
require_once '../logic/db.php';
// Wajib login
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
// Hanya tampil jika user sudah daftar sebagai nasabah
$hasNasabah = false;
if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $stmt->bind_param('i', $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->store_result();
    $hasNasabah = $stmt->num_rows > 0;
    $stmt->close();
}
if (!$hasNasabah) {
    header('Location: add_nasabah.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual ATM</title>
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
        .steganography-card {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            border: none;
        }
        .steganography-card .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1.5rem;
        }
        .upload-image-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 40px;
            text-align: center;
            background-color: #f8f9ff;
            transition: all 0.3s;
            cursor: pointer;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .upload-image-area:hover {
            border-color: #764ba2;
            background-color: #f0f0ff;
        }
        .upload-image-area.dragover {
            border-color: #764ba2;
            background-color: #e8e8ff;
        }
        .upload-image-area.has-image {
            padding: 10px;
            border: 2px solid #667eea;
        }
        .upload-icon {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .file-input {
            display: none;
        }
        .image-preview {
            max-width: 100%;
            max-height: 400px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }
        .preview-container {
            position: relative;
            display: inline-block;
        }
        .btn-remove-image {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-remove-image:hover {
            background: rgba(220, 53, 69, 1);
            transform: scale(1.1);
        }
        .text-input-area {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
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
        .result-area {
            display: none;
            margin-top: 30px;
            padding: 20px;
            background-color: #e8f5e9;
            border-radius: 8px;
            border: 2px solid #4caf50;
        }
        .result-area.show {
            display: block;
        }
        .result-image {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }
        .info-box {
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .info-box i {
            color: #2196f3;
            margin-right: 10px;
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
                <h2 class="mb-0">Virtual ATM</h2>
                <small class="text-muted">Kelola layanan ATM</small>
            </div>
        </div>

        <!-- Form Steganografi -->
        <div class="row">
            <div class="col-md-12">
                <div class="card steganography-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-shield-lock-fill me-2"></i>Steganografi - Sembunyikan Teks dalam Gambar</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="../logic/steganography_process.php" method="POST" enctype="multipart/form-data" id="formSteganography">
                            <!-- Info Box -->
                            <div class="info-box">
                                <i class="bi bi-info-circle-fill"></i>
                                <strong>Informasi:</strong> Unggah gambar dan masukkan teks yang ingin disembunyikan. Teks akan disisipkan ke dalam gambar menggunakan teknik steganografi.
                            </div>

                            <div class="row">
                                <!-- Kolom Kiri - Upload Gambar -->
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-bold mb-3">
                                        <i class="bi bi-image me-2"></i>Upload Gambar <span class="text-danger">*</span>
                                    </label>
                                    <div class="upload-image-area" id="uploadImageArea" 
                                         onclick="document.getElementById('imageInput').click()"
                                         ondrop="handleImageDrop(event)" 
                                         ondragover="handleImageDragOver(event)" 
                                         ondragleave="handleImageDragLeave(event)">
                                        <input type="file" id="imageInput" name="image" class="file-input" 
                                               accept="image/png,image/jpeg,image/jpg,image/bmp" required>
                                        
                                        <!-- Preview Image -->
                                        <div id="imagePreviewContainer" style="display: none;">
                                            <div class="preview-container">
                                                <img id="imagePreview" class="image-preview" alt="Preview">
                                                <button type="button" class="btn-remove-image" onclick="removeImage()" title="Hapus gambar">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                            <div class="text-center mt-3">
                                                <small class="text-muted" id="imageInfo"></small>
                                            </div>
                                        </div>
                                        
                                        <!-- Upload Placeholder -->
                                        <div id="uploadPlaceholder">
                                            <div class="upload-icon">
                                                <i class="bi bi-cloud-upload"></i>
                                            </div>
                                            <h5 class="mb-2">Seret dan Lepaskan Gambar di Sini</h5>
                                            <p class="text-muted mb-2">atau</p>
                                            <button type="button" class="btn btn-outline-primary">
                                                <i class="bi bi-folder-open me-2"></i>Pilih Gambar
                                            </button>
                                            <p class="text-muted mt-3 mb-0">
                                                <small>Format yang didukung: PNG, JPG, JPEG, BMP (Max: 10MB)</small>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan - Input Teks -->
                                <div class="col-md-6 mb-4">
                                    <label for="secretText" class="form-label fw-bold mb-3">
                                        <i class="bi bi-key me-2"></i>Teks Rahasia <span class="text-danger">*</span>
                                    </label>
                                    <div class="text-input-area">
                                        <textarea class="form-control" id="secretText" name="secret_text" rows="8" 
                                                  placeholder="Masukkan teks yang ingin disembunyikan ke dalam gambar..." 
                                                  required></textarea>
                                        <div class="mt-3 d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Teks akan disembunyikan dalam gambar menggunakan teknik steganografi
                                            </small>
                                            <small class="text-muted">
                                                <span id="charCount">0</span> / <span id="maxChars">5000</span> karakter
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Opsi Enkripsi (Opsional) -->
                                    <div class="mt-4">
                                        <label class="form-label fw-bold mb-3">
                                            <i class="bi bi-lock-fill me-2"></i>Opsi Enkripsi
                                        </label>
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="encryptText" name="encrypt">
                                                <label class="form-check-label" for="encryptText">
                                                    <strong>Enkripsi Teks</strong>
                                                    <br>
                                                    <small class="text-muted">Enkripsi teks sebelum menyembunyikannya dalam gambar</small>
                                                </label>
                                            </div>
                                        </div>
                                        
                                        <div id="encryptionOptions" style="display: none;">
                                            <label for="encryptionMethod" class="form-label">Metode Enkripsi</label>
                                            <select class="form-select" id="encryptionMethod" name="encryption_method">
                                                <option value="aes">AES-256</option>
                                                <option value="des">DES</option>
                                                <option value="base64">Base64 Encoding</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="reset" class="btn btn-outline-secondary" onclick="resetForm()">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-submit text-white">
                                    <i class="bi bi-shield-check me-2"></i>Proses Steganografi
                                </button>
                            </div>
                        </form>

                        <!-- Area Hasil -->
                        <div class="result-area" id="resultArea">
                            <h5 class="mb-3">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>Hasil Steganografi
                            </h5>
                            <div class="alert alert-success">
                                <i class="bi bi-info-circle me-2"></i>
                                Teks berhasil disembunyikan dalam gambar. Anda dapat mengunduh gambar yang sudah berisi teks rahasia.
                            </div>
                            <div class="text-center mb-3">
                                <img id="resultImage" class="result-image" alt="Hasil Steganografi">
                            </div>
                            <div class="text-center">
                                <a href="#" id="downloadLink" class="btn btn-success" download>
                                    <i class="bi bi-download me-2"></i>Unduh Gambar
                                </a>
                            </div>
                        </div>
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

        // Handle image input change
        document.getElementById('imageInput').addEventListener('change', function(e) {
            handleImageSelect(e.target.files[0]);
        });

        // Handle image select
        function handleImageSelect(file) {
            if (!file) return;
            
            // Validate file type
            const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/bmp'];
            if (!validTypes.includes(file.type)) {
                alert('Format file tidak didukung! Gunakan PNG, JPG, JPEG, atau BMP.');
                return;
            }
            
            // Validate file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 10MB.');
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const imagePreview = document.getElementById('imagePreview');
                const imagePreviewContainer = document.getElementById('imagePreviewContainer');
                const uploadPlaceholder = document.getElementById('uploadPlaceholder');
                const uploadImageArea = document.getElementById('uploadImageArea');
                const imageInfo = document.getElementById('imageInfo');
                
                imagePreview.src = e.target.result;
                imagePreviewContainer.style.display = 'block';
                uploadPlaceholder.style.display = 'none';
                uploadImageArea.classList.add('has-image');
                
                imageInfo.textContent = `${file.name} - ${formatFileSize(file.size)}`;
            };
            reader.readAsDataURL(file);
        }

        // Remove image
        function removeImage() {
            const imageInput = document.getElementById('imageInput');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            const uploadPlaceholder = document.getElementById('uploadPlaceholder');
            const uploadImageArea = document.getElementById('uploadImageArea');
            
            imageInput.value = '';
            imagePreviewContainer.style.display = 'none';
            uploadPlaceholder.style.display = 'block';
            uploadImageArea.classList.remove('has-image');
        }

        // Drag and drop handlers for image
        function handleImageDragOver(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.add('dragover');
        }

        function handleImageDragLeave(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
        }

        function handleImageDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const imageInput = document.getElementById('imageInput');
                imageInput.files = files;
                handleImageSelect(files[0]);
            }
        }

        // Character counter for text area
        const secretText = document.getElementById('secretText');
        const charCount = document.getElementById('charCount');
        const maxChars = 5000;
        
        secretText.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > maxChars) {
                charCount.style.color = '#dc3545';
                this.value = this.value.substring(0, maxChars);
                charCount.textContent = maxChars;
            } else if (length > maxChars * 0.9) {
                charCount.style.color = '#ffc107';
            } else {
                charCount.style.color = '#6c757d';
            }
        });

        // Show/hide encryption options
        document.getElementById('encryptText').addEventListener('change', function() {
            const encryptionOptions = document.getElementById('encryptionOptions');
            if (this.checked) {
                encryptionOptions.style.display = 'block';
            } else {
                encryptionOptions.style.display = 'none';
            }
        });

        // Reset form
        function resetForm() {
            document.getElementById('formSteganography').reset();
            removeImage();
            document.getElementById('resultArea').classList.remove('show');
            document.getElementById('encryptionOptions').style.display = 'none';
            charCount.textContent = '0';
            charCount.style.color = '#6c757d';
        }

        // Handle form submission (preview only, actual processing will be done in backend)
        document.getElementById('formSteganography').addEventListener('submit', function(e) {
            // Validation
            const imageInput = document.getElementById('imageInput');
            const secretText = document.getElementById('secretText');
            
            if (!imageInput.files || imageInput.files.length === 0) {
                e.preventDefault();
                alert('Silakan pilih gambar terlebih dahulu!');
                return false;
            }
            
            if (!secretText.value.trim()) {
                e.preventDefault();
                alert('Silakan masukkan teks rahasia!');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
            submitBtn.disabled = true;
            
            // Note: Actual steganography processing will be handled by backend
            // This is just for UI preview
        });
    </script>
</body>
</html>

