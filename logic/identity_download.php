<?php
declare(strict_types=1);

 
session_start();
require_once 'session.php';
require_once 'db.php';
require_once 'encryption.php';

if (!is_logged_in()) {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

// Ensure GD extension is available for image steganography
if (!extension_loaded('gd') || !function_exists('imagecreatefrompng')) {
    http_response_code(500);
    echo '<!doctype html><html><head><meta charset="utf-8"><title>GD Not Available</title></head><body style="font-family:Arial,Helvetica,sans-serif;padding:2rem;">';
    echo '<h2>GD extension belum aktif</h2>';
    echo '<p>Fungsi imagecreatefrompng() tidak tersedia. Aktifkan ekstensi <code>gd</code> di php.ini lalu restart Apache.</p>';
    echo '<ol>';
    echo '<li>Buka <code>php.ini</code> (mis. <code>C:\\xampp\\php\\php.ini</code>).</li>';
    echo '<li>Cari baris <code>;extension=gd</code> atau <code>;extension=gd2</code> lalu hapus tanda titik koma sehingga menjadi <code>extension=gd</code>.</li>';
    echo '<li>Simpan file dan restart Apache dari XAMPP Control Panel.</li>';
    echo '</ol>';
    echo '</body></html>';
    exit;
}

// Cek apakah user sudah pernah generate/download
$stmt = $mysqli->prepare('SELECT id FROM identity_card WHERE user_id = ? LIMIT 1');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$stmt->store_result();
$already = $stmt->num_rows > 0;
$stmt->close();

if ($already) {
    http_response_code(403);
    echo 'Anda sudah mengunduh Virtual Identity sekali. Tidak dapat mengunduh lagi.';
    exit;
}

// Path asset dasar
$projectRoot = dirname(__DIR__);
$assetPath = $projectRoot . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'Khator_id - Edited.png';
if (!file_exists($assetPath)) {
    http_response_code(500);
    echo 'Asset not found';
    exit;
}

// Hash username dengan Argon2id
$username = $_SESSION['user']['username'];
$hash = password_hash($username, PASSWORD_ARGON2ID);

// Siapkan file sementara
$tmpDir = $projectRoot . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'tmp';
if (!is_dir($tmpDir)) {@mkdir($tmpDir, 0755, true);} 
$tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'virtual_identity_' . $_SESSION['user']['id'] . '_' . time() . '.png';

// Embed payload ke LSB Blue + Alpha (2 bit/pixel)
try {
    if (!embedLsbToPngBlueAlpha($assetPath, $tmpFile, $hash)) {
        throw new Exception('Failed to embed payload');
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Steganography failed: ' . htmlspecialchars($e->getMessage());
    exit;
}

// Catat sebagai sudah diunduh
$stmt = $mysqli->prepare('INSERT INTO identity_card (user_id) VALUES (?)');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$stmt->close();

// Pastikan tidak ada output buffer mengganggu stream
if (function_exists('ob_get_level')) {
    while (ob_get_level() > 0) { ob_end_clean(); }
}
// Kirim file untuk diunduh
header('Content-Type: image/png');
header('Content-Length: ' . (string)filesize($tmpFile));
header('Content-Disposition: attachment; filename="Khator_Virtual_Identity.png"');
readfile($tmpFile);
@unlink($tmpFile);
exit;


