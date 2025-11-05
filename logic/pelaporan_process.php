<?php
declare(strict_types=1);

session_start();
require_once 'session.php';
require_once 'db.php';
require_once 'encryption.php';

if (!is_logged_in()) { header('Location: ../screens/login.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../screens/pelaporan.php'); exit; }

$userId = (int)($_SESSION['user']['id'] ?? 0);
$judul = trim($_POST['judul'] ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');

if ($judul === '' || $deskripsi === '') {
    $_SESSION['pelaporan_error'] = 'Judul dan deskripsi wajib diisi.';
    header('Location: ../screens/pelaporan.php');
    exit;
}
// Limits: judul <= 150, deskripsi <= 5000
if (strlen($judul) > 150) {
    $_SESSION['pelaporan_error'] = 'Judul maksimal 150 karakter.';
    header('Location: ../screens/pelaporan.php');
    exit;
}
if (strlen($deskripsi) > 5000) {
    $_SESSION['pelaporan_error'] = 'Deskripsi terlalu panjang (maksimal 5000 karakter).';
    header('Location: ../screens/pelaporan.php');
    exit;
}

// Cek apakah user sudah pernah submit pelaporan (hanya 1x per user) sesuai schema (created_by)
$stmtCheck = $mysqli->prepare('SELECT id FROM pelaporan WHERE created_by = ? LIMIT 1');
$stmtCheck->bind_param('i', $userId);
$stmtCheck->execute();
$stmtCheck->store_result();
$alreadySubmitted = $stmtCheck->num_rows > 0;
$stmtCheck->close();

if ($alreadySubmitted) {
    $_SESSION['pelaporan_error'] = 'Anda sudah mengirim pelaporan. Setiap user hanya dapat mengirim pelaporan sekali.';
    header('Location: ../screens/pelaporan.php');
    exit;
}

// Super encryption untuk field teks (Caesar + RC4) dengan key berbasis user/email
$superKey = $_SESSION['user']['email'] ?? ($_SESSION['user']['username'] ?? 'khatorbank');
$judulEnc = encryptSuperCaesarRc4($judul, $superKey);
$deskripsiEnc = encryptSuperCaesarRc4($deskripsi, $superKey);

// Mulai transaksi
$mysqli->begin_transaction();
try {
    $filePathStored = null;
    $fileOriginal = null;
    $mimeType = null;
    $fileSize = null;

    if (isset($_FILES['dokumen']) && $_FILES['dokumen']['error'] === UPLOAD_ERR_OK) {
        $origName = $_FILES['dokumen']['name'];
        $tmpName  = $_FILES['dokumen']['tmp_name'];
        $fileOriginal = $origName;
        $mimeType = function_exists('mime_content_type') ? @mime_content_type($tmpName) : ($_FILES['dokumen']['type'] ?? null);
        $fileSize = @filesize($tmpName) ?: null;

        // Siapkan folder simpan terenkripsi
        $projectRoot = dirname(__DIR__);
        $destDir = $projectRoot . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'pelaporan';
        if (!is_dir($destDir)) { @mkdir($destDir, 0755, true); }

        // Rename pola: report_{userId}_{timestamp}.{ext}.chacha
        $ext = pathinfo($origName, PATHINFO_EXTENSION);
        $timestamp = date('Ymd_His');
        $baseName = 'report_' . $userId . '_' . $timestamp;
        $encryptedName = $baseName . ($ext ? ('.' . strtolower($ext)) : '') . '.chacha';
        $destEncrypted = $destDir . DIRECTORY_SEPARATOR . $encryptedName;

        // Enkripsi file dengan ChaCha20
        if (!encryptFileChaCha20($tmpName, $destEncrypted)) {
            throw new Exception('Gagal mengenkripsi file pelaporan.');
        }
        $filePathStored = 'upload/pelaporan/' . $encryptedName; // simpan path relatif untuk ditampilkan/download nanti
    }

    // Simpan ke DB sesuai schema: judul, deskripsi, file_name, file_path, mime_type, file_size, status, created_by
    $stmt = $mysqli->prepare('INSERT INTO pelaporan (judul, deskripsi, file_name, file_path, mime_type, file_size, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) { throw new Exception('Prepare gagal.'); }
    $status = 'baru';
    $stmt->bind_param('sssssisi', $judulEnc, $deskripsiEnc, $fileOriginal, $filePathStored, $mimeType, $fileSize, $status, $userId);
    // Note: space in types above would be invalid; adjust below
    $stmt->execute();
    $stmt->close();

    $mysqli->commit();
    $_SESSION['pelaporan_success'] = 'Pelaporan berhasil dikirim.';
    header('Location: ../screens/pelaporan.php');
    exit;
} catch (Throwable $e) {
    $mysqli->rollback();
    $_SESSION['pelaporan_error'] = 'Gagal mengirim pelaporan: ' . $e->getMessage();
    header('Location: ../screens/pelaporan.php');
    exit;
}


