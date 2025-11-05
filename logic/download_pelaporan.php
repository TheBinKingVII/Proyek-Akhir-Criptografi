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

$pelaporanId = (int)($_GET['id'] ?? 0);
if ($pelaporanId <= 0) {
    http_response_code(400);
    echo 'Invalid ID';
    exit;
}

// Ambil data pelaporan dan pastikan milik user yang login
$stmt = $mysqli->prepare('SELECT file_path, file_name, created_by FROM pelaporan WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $pelaporanId);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    http_response_code(404);
    echo 'Pelaporan tidak ditemukan.';
    exit;
}

if ((int)$row['created_by'] !== (int)$_SESSION['user']['id']) {
    http_response_code(403);
    echo 'Anda tidak memiliki akses ke dokumen ini.';
    exit;
}

$filePath = $row['file_path'];
$originalName = $row['file_name'] ?? 'document';

if (empty($filePath)) {
    http_response_code(404);
    echo 'Dokumen tidak ditemukan.';
    exit;
}

// Path absolut ke file terenkripsi
$projectRoot = dirname(__DIR__);
$encryptedFilePath = $projectRoot . DIRECTORY_SEPARATOR . $filePath;

if (!file_exists($encryptedFilePath)) {
    http_response_code(404);
    echo 'File tidak ditemukan di server.';
    exit;
}

// Dekripsi ke file sementara
$tmpDir = $projectRoot . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'tmp';
if (!is_dir($tmpDir)) {
    @mkdir($tmpDir, 0755, true);
}

$tmpDecrypted = $tmpDir . DIRECTORY_SEPARATOR . 'pelaporan_' . $pelaporanId . '_' . time() . '_' . basename($originalName);

try {
    if (!decryptFileChaCha20($encryptedFilePath, $tmpDecrypted)) {
        http_response_code(500);
        echo 'Gagal mendekripsi file.';
        exit;
    }

    // Stream file terdekripsi
    if (function_exists('ob_get_level')) {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }

    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . filesize($tmpDecrypted));
    header('Content-Disposition: attachment; filename="' . htmlspecialchars($originalName, ENT_QUOTES, 'UTF-8') . '"');
    
    readfile($tmpDecrypted);
    @unlink($tmpDecrypted);
    exit;
} catch (Throwable $e) {
    @unlink($tmpDecrypted ?? '');
    http_response_code(500);
    echo 'Error: ' . htmlspecialchars($e->getMessage());
    exit;
}

