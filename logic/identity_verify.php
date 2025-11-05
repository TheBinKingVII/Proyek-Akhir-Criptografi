<?php
declare(strict_types=1);

session_start();
require_once 'session.php';
require_once 'db.php';
require_once 'encryption.php';

if (!is_logged_in()) { header('Location: ../screens/login.php'); exit; }

// Hanya untuk user yang sudah terdaftar sebagai nasabah
$hasNasabah = false;
if ($stmt = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $stmt->bind_param('i', $_SESSION['user']['id']);
    $stmt->execute();
    $stmt->store_result();
    $hasNasabah = $stmt->num_rows > 0;
    $stmt->close();
}
if (!$hasNasabah) { header('Location: ../screens/add_nasabah.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../screens/verify_identity.php');
    exit;
}

if (!isset($_FILES['vi_file']) || $_FILES['vi_file']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['vi_error'] = 'Silakan pilih file gambar PNG hasil Virtual Identity.';
    header('Location: ../screens/verify_identity.php');
    exit;
}

$file = $_FILES['vi_file'];

// Validasi MIME secara andal di Windows/Linux menggunakan tmp_name
$mime = function_exists('mime_content_type') ? @mime_content_type($file['tmp_name']) : '';
if ($mime !== 'image/png') {
    $_SESSION['vi_error'] = 'File harus PNG (gambar Virtual Identity).';
    header('Location: ../screens/verify_identity.php');
    exit;
}

// Ekstrak payload dari gambar (Blue+Alpha LSB)
try {
    $hash = extractLsbFromPngBlueAlpha($file['tmp_name']);
} catch (Throwable $e) {
    $_SESSION['vi_error'] = 'Gagal membaca data steganografi: ' . $e->getMessage();
    header('Location: ../screens/verify_identity.php');
    exit;
}

$username = $_SESSION['user']['username'] ?? '';
if ($username === '' || $hash === '') {
    $_SESSION['vi_error'] = 'Data tidak valid.';
    header('Location: ../screens/verify_identity.php');
    exit;
}

// Verifikasi hash Argon2id cocok dengan username
if (!password_verify($username, $hash)) {
    // Jika tidak cocok → logout paksa
    require_once __DIR__ . '/session.php';
    logout_and_redirect('../screens/login.php');
}

// Berhasil, set flag sesi dan kirim data untuk ditampilkan
$_SESSION['identity_verified'] = true;
$_SESSION['vi_success'] = 'Verifikasi berhasil.';
$_SESSION['vi_debug'] = [
    'username' => $username,
    'extracted_hash' => $hash,
    'rehash_preview' => password_hash($username, PASSWORD_ARGON2ID),
];
// Kembali ke halaman verifikasi agar bisa menampilkan detail lalu auto-redirect
header('Location: ../screens/verify_identity.php');
exit;


