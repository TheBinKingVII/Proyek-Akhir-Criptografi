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

$docId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mode = isset($_GET['mode']) && $_GET['mode'] === 'inline' ? 'inline' : 'attachment';

if ($docId <= 0) {
    http_response_code(400);
    echo 'Invalid request';
    exit;
}

// Ensure the document belongs to current user via nasabah.created_by
$sql = 'SELECT d.id, d.nasabah_id, d.jenis, d.file_name, d.file_path, d.mime_type, d.file_size
        FROM dokumen d
        INNER JOIN nasabah n ON n.id = d.nasabah_id
        WHERE d.id = ? AND n.created_by = ?
        LIMIT 1';

if (!$stmt = $mysqli->prepare($sql)) {
    http_response_code(500);
    echo 'Server error';
    exit;
}

$stmt->bind_param('ii', $docId, $_SESSION['user']['id']);
$stmt->execute();
$res = $stmt->get_result();
$doc = $res ? $res->fetch_assoc() : null;
$stmt->close();

if (!$doc) {
    http_response_code(404);
    echo 'File not found';
    exit;
}

// Build absolute path to encrypted file
$projectRoot = dirname(__DIR__); // to project root
$encryptedPath = $projectRoot . DIRECTORY_SEPARATOR . $doc['file_path'];

if (!file_exists($encryptedPath)) {
    http_response_code(404);
    echo 'Encrypted file not found';
    exit;
}

// Decrypt to temporary file
$tmpDir = $projectRoot . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . 'tmp';
if (!is_dir($tmpDir)) {
    @mkdir($tmpDir, 0755, true);
}

$ext = pathinfo($doc['file_name'], PATHINFO_EXTENSION);
$tmpFile = $tmpDir . DIRECTORY_SEPARATOR . 'dec_' . $doc['id'] . '_' . time() . '.' . $ext;

try {
    if (!decryptFileChaCha20($encryptedPath, $tmpFile)) {
        throw new Exception('decrypt failed');
    }
} catch (Throwable $e) {
    @unlink($tmpFile);
    http_response_code(500);
    echo 'Failed to decrypt file';
    exit;
}

// Serve file
$mime = $doc['mime_type'] ?: 'application/octet-stream';
$disposition = $mode === 'inline' ? 'inline' : 'attachment';
$downloadName = $doc['file_name'];

header('Content-Type: ' . $mime);
header('Content-Length: ' . (string)filesize($tmpFile));
header('Content-Disposition: ' . $disposition . '; filename="' . basename($downloadName) . '"');
header('X-Content-Type-Options: nosniff');

readfile($tmpFile);
@unlink($tmpFile);
exit;


