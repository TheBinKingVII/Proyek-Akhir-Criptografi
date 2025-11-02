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
        .form-control:focus {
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
        .form-section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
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
                <h2 class="mb-0">Tambah Nasabah</h2>
                <small class="text-muted">Registrasi nasabah baru</small>
            </div>
        </div>

        <!-- Form Tambah Nasabah -->
        <div class="row">
            <div class="col-md-12">
                <div class="card form-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Form Registrasi Nasabah</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="../logic/add_nasabah_process.php" method="POST" id="formAddNasabah">
                            <!-- Data Pribadi -->
                            <h6 class="form-section-title">
                                <i class="bi bi-person-fill me-2"></i>Data Pribadi
                            </h6>
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_lengkap" class="form-label">
                                        <i class="bi bi-person me-1"></i>Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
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
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" placeholder="Masukkan tempat lahir" required>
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
                                    <input type="tel" class="form-control" id="no_telepon" name="no_telepon" placeholder="08xxxxxxxxxx" pattern="[0-9]{10,13}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope me-1"></i>Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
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
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-4 mb-3">
                                    <label for="provinsi" class="form-label">
                                        <i class="bi bi-map me-1"></i>Provinsi <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="provinsi" name="provinsi" placeholder="Masukkan provinsi" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="kota" class="form-label">
                                        <i class="bi bi-building me-1"></i>Kota/Kabupaten <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="kota" name="kota" placeholder="Masukkan kota/kabupaten" required>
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
                                    <input type="text" class="form-control" id="pekerjaan" name="pekerjaan" placeholder="Masukkan pekerjaan" required>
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

                            <!-- Tombol Submit -->
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="reset" class="btn btn-outline-secondary">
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
</body>
</html>

