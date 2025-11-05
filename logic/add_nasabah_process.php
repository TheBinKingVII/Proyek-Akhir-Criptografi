<?php
declare(strict_types=1);

session_start();

require 'session.php';
require 'db.php';
require 'encryption.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../screens/add_nasabah.php');
    exit;
}

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error'] = 'Anda harus login terlebih dahulu.';
    header('Location: ../screens/login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];

// Get form data
$nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
$nik = trim($_POST['nik'] ?? '');
$tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
$tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$status_pernikahan = $_POST['status_pernikahan'] ?? '';
$no_telepon = trim($_POST['no_telepon'] ?? '');
$email = trim($_SESSION['user']['email'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$provinsi = trim($_POST['provinsi'] ?? '');
$kota = trim($_POST['kota'] ?? '');
$kode_pos = trim($_POST['kode_pos'] ?? '');
$pekerjaan = trim($_POST['pekerjaan'] ?? '');
$pendapatan = $_POST['pendapatan'] ?? '';

$errors = [];

// Validation
if (empty($nama_lengkap)) $errors[] = 'Nama lengkap wajib diisi.';
if (strlen($nama_lengkap) > 100) $errors[] = 'Nama lengkap maksimal 100 karakter.';
if (empty($nik) || strlen($nik) !== 16) $errors[] = 'NIK harus 16 digit.';
if (empty($tempat_lahir)) $errors[] = 'Tempat lahir wajib diisi.';
if (strlen($tempat_lahir) > 50) $errors[] = 'Tempat lahir maksimal 50 karakter.';
if (empty($tanggal_lahir)) $errors[] = 'Tanggal lahir wajib diisi.';
if (empty($jenis_kelamin)) $errors[] = 'Jenis kelamin wajib diisi.';
if (empty($status_pernikahan)) $errors[] = 'Status pernikahan wajib diisi.';
if (empty($no_telepon)) $errors[] = 'No. telepon wajib diisi.';
if (strlen($no_telepon) > 13) $errors[] = 'No. telepon maksimal 13 digit.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email akun tidak valid.';
if (empty($alamat)) $errors[] = 'Alamat wajib diisi.';
if (strlen($alamat) > 300) $errors[] = 'Alamat maksimal 300 karakter.';
if (empty($provinsi)) $errors[] = 'Provinsi wajib diisi.';
if (strlen($provinsi) > 50) $errors[] = 'Provinsi maksimal 50 karakter.';
if (empty($kota)) $errors[] = 'Kota wajib diisi.';
if (strlen($kota) > 50) $errors[] = 'Kota maksimal 50 karakter.';
if (empty($kode_pos) || strlen($kode_pos) !== 5) $errors[] = 'Kode pos harus 5 digit.';
if (empty($pekerjaan)) $errors[] = 'Pekerjaan wajib diisi.';
if (strlen($pekerjaan) > 60) $errors[] = 'Pekerjaan maksimal 60 karakter.';
if (empty($pendapatan)) $errors[] = 'Pendapatan wajib diisi.';

// Check if NIK already exists (compare with encrypted value for deterministic 3DES-IV)
if (empty($errors)) {
    try {
        $nik_enc_check = encrypt3DES($nik);
    } catch (Throwable $e) {
        $nik_enc_check = '';
    }
    if ($nik_enc_check !== '') {
        $stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE nik = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $nik_enc_check);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $errors[] = 'NIK sudah terdaftar.';
            }
            $stmt->close();
        }
    }
}

// Validate uploaded files
$fileTypes = ['ktp', 'kk', 'npwp', 'foto', 'slip_gaji', 'lainnya'];
$requiredFiles = ['ktp', 'kk', 'npwp', 'foto', 'slip_gaji'];

foreach ($requiredFiles as $type) {
    $inputName = 'file_' . $type;
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File ' . strtoupper($type) . ' wajib diupload.';
    }
}

if (!empty($errors)) {
    $_SESSION['add_nasabah_errors'] = $errors;
    header('Location: ../screens/add_nasabah.php');
    exit;
}

// Start transaction
$mysqli->begin_transaction();

try {
    // Encrypt sensitive data with 3DES
    $nama_lengkap_enc = encrypt3DES($nama_lengkap);
    $nik_enc = encrypt3DES($nik);
    $tempat_lahir_enc = encrypt3DES($tempat_lahir);
    $no_telepon_enc = encrypt3DES($no_telepon);
    $email_enc = encrypt3DES($email);
    $alamat_enc = encrypt3DES($alamat);
    $provinsi_enc = encrypt3DES($provinsi);
    $kota_enc = encrypt3DES($kota);
    $pekerjaan_enc = encrypt3DES($pekerjaan);
    
    // Insert nasabah data (encrypted)
    $stmt = $mysqli->prepare('INSERT INTO nasabah (nama_lengkap, nik, tempat_lahir, tanggal_lahir, jenis_kelamin, status_pernikahan, no_telepon, email, alamat, provinsi, kota, kode_pos, pekerjaan, pendapatan, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    
    if (!$stmt) {
        throw new Exception('Prepare statement failed: ' . $mysqli->error);
    }
    
    $stmt->bind_param('ssssssssssssssi',
        $nama_lengkap_enc,
        $nik_enc,
        $tempat_lahir_enc,
        $tanggal_lahir,
        $jenis_kelamin,
        $status_pernikahan,
        $no_telepon_enc,
        $email_enc,
        $alamat_enc,
        $provinsi_enc,
        $kota_enc,
        $kode_pos,
        $pekerjaan_enc,
        $pendapatan,
        $user_id
    );
    
    if (!$stmt->execute()) {
        throw new Exception('Insert nasabah failed: ' . $stmt->error);
    }
    
    $nasabah_id = $mysqli->insert_id;
    $stmt->close();
    
    // Create upload directory if not exists
    $uploadDir = '../upload/dokumen/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Process uploaded files
    foreach ($fileTypes as $type) {
        $inputName = 'file_' . $type;
        
        // Skip if file not uploaded (optional files)
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            continue;
        }
        
        $file = $_FILES[$inputName];
        
        // Validate file size (5MB max)
        if ($file['size'] > 5 * 1024 * 1024) {
            throw new Exception('File ' . $type . ' terlalu besar (max 5MB).');
        }
        
        // Validate file type
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if ($type === 'foto') {
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        }
        if ($type === 'lainnya') {
            $allowedTypes = array_merge($allowedTypes, ['application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
        }
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception('Format file ' . $type . ' tidak didukung.');
        }
        
        // Get file extension
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);

        // Rename file terenkripsi: id_nasabah_jenis.ext.chacha
        $encryptedName = $nasabah_id . '_' . $type . ($ext ? ('.' . $ext) : '') . '.chacha';
        $tempName = 'temp_' . $nasabah_id . '_' . $type . ($ext ? ('.' . $ext) : '');
        $tempPath = $uploadDir . $tempName;
        $encryptedPath = $uploadDir . $encryptedName;
        
        // Move uploaded file to temp location
        if (!move_uploaded_file($file['tmp_name'], $tempPath)) {
            throw new Exception('Gagal menyimpan file ' . $type);
        }
        
        // Encrypt file with ChaCha20
        if (!encryptFileChaCha20($tempPath, $encryptedPath)) {
            unlink($tempPath);
            throw new Exception('Gagal mengenkripsi file ' . $type);
        }
        
        // Remove temp file
        unlink($tempPath);
        
        // Insert dokumen record
        $stmt = $mysqli->prepare('INSERT INTO dokumen (nasabah_id, jenis, file_name, file_path, mime_type, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if (!$stmt) {
            throw new Exception('Prepare dokumen failed: ' . $mysqli->error);
        }
        
        $filePath = 'upload/dokumen/' . $encryptedName;
        $originalFileName = $file['name'];
        $fileSize = $file['size'];
        
        $stmt->bind_param('issssii',
            $nasabah_id,
            $type,
            $originalFileName,
            $filePath,
            $mimeType,
            $fileSize,
            $user_id
        );
        
        if (!$stmt->execute()) {
            unlink($encryptedPath);
            throw new Exception('Insert dokumen failed: ' . $stmt->error);
        }
        
        $stmt->close();
    }
    
    // Commit transaction
    $mysqli->commit();
    
    $_SESSION['add_nasabah_success'] = 'Data nasabah berhasil disimpan.';
    header('Location: ../screens/dashboard.php');
    exit;
    
} catch (Exception $e) {
    // Rollback transaction
    $mysqli->rollback();
    
    $_SESSION['add_nasabah_errors'] = ['Terjadi kesalahan: ' . $e->getMessage()];
    header('Location: ../screens/add_nasabah.php');
    exit;
}

