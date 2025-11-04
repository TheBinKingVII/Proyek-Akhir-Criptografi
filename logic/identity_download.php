<?php
declare(strict_types=1);

session_start();
require_once 'session.php';
require_once 'db.php';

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

// Steganography sederhana (LSB pada channel biru) menggunakan GD
$src = imagecreatefrompng($assetPath);
if (!$src) {
    http_response_code(500);
    echo 'Failed to open image';
    exit;
}
// Pastikan truecolor dan non-blended write untuk menjaga LSB
if (function_exists('imageistruecolor') && !imageistruecolor($src)) {
    if (function_exists('imagepalettetotruecolor')) {
        @imagepalettetotruecolor($src);
    } else {
        $wTC = imagesx($src); $hTC = imagesy($src);
        $tmpTC = imagecreatetruecolor($wTC, $hTC);
        imagealphablending($tmpTC, false);
        imagesavealpha($tmpTC, true);
        imagecopy($tmpTC, $src, 0, 0, 0, 0, $wTC, $hTC);
        imagedestroy($src);
        $src = $tmpTC;
    }
}
imagealphablending($src, false);
imagesavealpha($src, true);

// Data yang disisipkan: panjang 16 bit + payload hash (pakai hash penuh)
$payload = $hash;
$bin = '';
$len = strlen($payload);
$lenBin = str_pad(decbin($len), 16, '0', STR_PAD_LEFT);
for ($i = 0; $i < 16; $i++) { $bin .= $lenBin[$i]; }
for ($i = 0; $i < $len; $i++) {
    $byte = ord($payload[$i]);
    $bin .= str_pad(decbin($byte), 8, '0', STR_PAD_LEFT);
}

$w = imagesx($src);
$h = imagesy($src);
$neededBits = strlen($bin);
$capacity = $w * $h; // 1 bit per pixel (channel biru)
if ($neededBits > $capacity) {
    imagedestroy($src);
    http_response_code(500);
    echo 'Image capacity too small';
    exit;
}

$bitIdx = 0;
for ($y = 0; $y < $h && $bitIdx < $neededBits; $y++) {
    for ($x = 0; $x < $w && $bitIdx < $neededBits; $x++) {
        $rgb = imagecolorat($src, $x, $y);
        $a = ($rgb & 0x7F000000) >> 24; // GD stores alpha inverted sometimes; keep as-is
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $bit = (int)$bin[$bitIdx++];
        // set LSB of blue
        if (($b & 1) !== $bit) {
            if ($b === 255) { $b--; } else { $b++; }
        }
        $color = imagecolorallocatealpha($src, $r, $g, $b, $a);
        imagesetpixel($src, $x, $y, $color);
    }
}

// Simpan ke file sementara
$tmpDir = $projectRoot . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'tmp';
if (!is_dir($tmpDir)) {@mkdir($tmpDir, 0755, true);} 
$tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'virtual_identity_' . $_SESSION['user']['id'] . '_' . time() . '.png';
imagepng($src, $tmpFile);
imagedestroy($src);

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


