<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dokumen</title>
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
        .upload-card {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            border: none;
        }
        .upload-card .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 1.5rem;
        }
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 40px;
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
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .file-input {
            display: none;
        }
        .file-preview {
            margin-top: 20px;
            padding: 15px;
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
            padding: 10px;
            background: white;
            border-radius: 5px;
            margin-bottom: 10px;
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
            font-size: 1.5rem;
            margin-right: 10px;
            color: #667eea;
        }
        .file-name {
            font-weight: 500;
            color: #495057;
        }
        .file-size {
            color: #6c757d;
            font-size: 0.875rem;
            margin-left: 10px;
        }
        .btn-remove {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            padding: 5px 10px;
        }
        .btn-remove:hover {
            color: #c82333;
        }
        .document-type-card {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .document-type-card:hover {
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
        }
        .document-type-card.active {
            border-color: #667eea;
            background-color: #f8f9ff;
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
</head>
<body>
    <!-- Include Sidebar -->
    <?php include '../component/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Upload Dokumen</h2>
                <small class="text-muted">Unggah dokumen nasabah</small>
            </div>
        </div>

        <!-- Form Upload Dokumen -->
        <div class="row">
            <div class="col-md-12">
                <div class="card upload-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-cloud-upload-fill me-2"></i>Upload Dokumen Nasabah</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="../logic/upload_document_process.php" method="POST" enctype="multipart/form-data" id="formUploadDoc">
                            <!-- Pilih Nasabah -->
                            <div class="mb-4">
                                <label for="nasabah_id" class="form-label fw-bold">
                                    <i class="bi bi-person-circle me-2"></i>Pilih Nasabah <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg" id="nasabah_id" name="nasabah_id" required>
                                    <option value="">-- Pilih Nasabah --</option>
                                    <option value="1">John Doe - NIK: 1234567890123456</option>
                                    <option value="2">Jane Smith - NIK: 2345678901234567</option>
                                    <!-- Data akan diambil dari database -->
                                </select>
                                <small class="text-muted">Pilih nasabah yang akan diunggah dokumennya</small>
                            </div>

                            <!-- Jenis Dokumen -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-file-earmark-text me-2"></i>Jenis Dokumen <span class="text-danger">*</span>
                                </label>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="document-type-card">
                                            <input type="radio" name="jenis_dokumen" id="ktp" value="ktp" required>
                                            <label for="ktp" class="ms-2 mb-0 cursor-pointer">
                                                <i class="bi bi-card-heading text-primary me-2"></i>
                                                <strong>KTP</strong>
                                                <br>
                                                <small class="text-muted">Kartu Tanda Penduduk</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="document-type-card">
                                            <input type="radio" name="jenis_dokumen" id="kk" value="kk" required>
                                            <label for="kk" class="ms-2 mb-0 cursor-pointer">
                                                <i class="bi bi-people text-success me-2"></i>
                                                <strong>Kartu Keluarga</strong>
                                                <br>
                                                <small class="text-muted">Kartu Keluarga</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="document-type-card">
                                            <input type="radio" name="jenis_dokumen" id="npwp" value="npwp" required>
                                            <label for="npwp" class="ms-2 mb-0 cursor-pointer">
                                                <i class="bi bi-receipt text-warning me-2"></i>
                                                <strong>NPWP</strong>
                                                <br>
                                                <small class="text-muted">Nomor Pokok Wajib Pajak</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="document-type-card">
                                            <input type="radio" name="jenis_dokumen" id="foto" value="foto" required>
                                            <label for="foto" class="ms-2 mb-0 cursor-pointer">
                                                <i class="bi bi-image text-info me-2"></i>
                                                <strong>Foto</strong>
                                                <br>
                                                <small class="text-muted">Pas Foto 3x4</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="document-type-card">
                                            <input type="radio" name="jenis_dokumen" id="slip_gaji" value="slip_gaji" required>
                                            <label for="slip_gaji" class="ms-2 mb-0 cursor-pointer">
                                                <i class="bi bi-file-earmark-spreadsheet text-danger me-2"></i>
                                                <strong>Slip Gaji</strong>
                                                <br>
                                                <small class="text-muted">Bukti Penghasilan</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="document-type-card">
                                            <input type="radio" name="jenis_dokumen" id="lainnya" value="lainnya" required>
                                            <label for="lainnya" class="ms-2 mb-0 cursor-pointer">
                                                <i class="bi bi-file-earmark text-secondary me-2"></i>
                                                <strong>Dokumen Lainnya</strong>
                                                <br>
                                                <small class="text-muted">Dokumen Tambahan</small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Area -->
                            <div class="mb-4">
                                <label class="form-label fw-bold mb-3">
                                    <i class="bi bi-upload me-2"></i>Unggah File <span class="text-danger">*</span>
                                </label>
                                <div class="upload-area" onclick="document.getElementById('fileInput').click()" 
                                     ondrop="handleDrop(event)" ondragover="handleDragOver(event)" ondragleave="handleDragLeave(event)">
                                    <input type="file" id="fileInput" name="file_dokumen" class="file-input" 
                                           accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-upload"></i>
                                    </div>
                                    <h5 class="mb-2">Seret dan Lepaskan File di Sini</h5>
                                    <p class="text-muted mb-2">atau</p>
                                    <button type="button" class="btn btn-outline-primary">
                                        <i class="bi bi-folder-open me-2"></i>Pilih File
                                    </button>
                                    <p class="text-muted mt-3 mb-0">
                                        <small>Format yang didukung: PDF, JPG, PNG, DOC, DOCX (Max: 5MB)</small>
                                    </p>
                                </div>
                                
                                <!-- File Preview -->
                                <div class="file-preview" id="filePreview">
                                    <h6 class="mb-3">File yang Dipilih:</h6>
                                    <div id="fileList"></div>
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-4">
                                <label for="keterangan" class="form-label fw-bold">
                                    <i class="bi bi-card-text me-2"></i>Keterangan
                                </label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                          placeholder="Tambahkan keterangan tambahan (opsional)"></textarea>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="reset" class="btn btn-outline-secondary" onclick="resetForm()">
                                    <i class="bi bi-arrow-counterclockwise me-2"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary btn-submit text-white">
                                    <i class="bi bi-cloud-upload me-2"></i>Upload Dokumen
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

        // Handle file input change
        document.getElementById('fileInput').addEventListener('change', function(e) {
            handleFileSelect(e.target.files);
        });

        // Handle file select
        function handleFileSelect(files) {
            const fileList = document.getElementById('fileList');
            const filePreview = document.getElementById('filePreview');
            fileList.innerHTML = '';
            
            if (files.length > 0) {
                Array.from(files).forEach((file, index) => {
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
                        <button type="button" class="btn-remove" onclick="removeFile(${index})">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    `;
                    fileList.appendChild(fileItem);
                });
                filePreview.classList.add('show');
            } else {
                filePreview.classList.remove('show');
            }
        }

        // Remove file
        function removeFile(index) {
            const fileInput = document.getElementById('fileInput');
            const filePreview = document.getElementById('filePreview');
            fileInput.value = '';
            filePreview.classList.remove('show');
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

        function handleDrop(e) {
            e.preventDefault();
            e.stopPropagation();
            e.currentTarget.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('fileInput').files = files;
                handleFileSelect(files);
            }
        }

        // Reset form
        function resetForm() {
            document.getElementById('formUploadDoc').reset();
            document.getElementById('filePreview').classList.remove('show');
            document.querySelectorAll('.document-type-card').forEach(card => {
                card.classList.remove('active');
            });
        }

        // Add click handlers to document type cards
        document.querySelectorAll('.document-type-card').forEach(card => {
            card.addEventListener('click', function(e) {
                // Prevent double triggering if clicking on label
                if (e.target.tagName !== 'INPUT') {
                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) {
                        radio.checked = true;
                        radio.dispatchEvent(new Event('change'));
                    }
                }
            });
        });

        // Add radio change handlers to update card styling
        document.querySelectorAll('input[name="jenis_dokumen"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.document-type-card').forEach(card => {
                    card.classList.remove('active');
                });
                if (this.checked) {
                    this.closest('.document-type-card').classList.add('active');
                }
            });
        });
    </script>
</body>
</html>

