<?php
declare(strict_types=1);

session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../screens/login.php');
    exit;
}

require 'db.php';

$loginId = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($loginId === '' || $password === '') {
    $_SESSION['login_error'] = 'Username dan password wajib diisi.';
    header('Location: ../screens/login.php');
    exit;
}

// Allow username or email
$stmt = $mysqli->prepare('SELECT id, username, email, password_hash, full_name, role FROM users WHERE username = ? OR email = ? LIMIT 1');
if (!$stmt) {
    $_SESSION['login_error'] = 'Kesalahan server.';
    header('Location: ../screens/login.php');
    exit;
}
$stmt->bind_param('ss', $loginId, $loginId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['login_error'] = 'Kredensial tidak valid.';
    header('Location: ../screens/login.php');
    exit;
}

// Optional: rehash if needed (e.g., algorithm cost changed)
if (password_needs_rehash($user['password_hash'], PASSWORD_ARGON2ID)) {
    $newHash = password_hash($password, PASSWORD_ARGON2ID);
    if ($upd = $mysqli->prepare('UPDATE users SET password_hash = ? WHERE id = ?')) {
        $upd->bind_param('si', $newHash, $user['id']);
        $upd->execute();
        $upd->close();
    }
}

// Set session
$_SESSION['user'] = [
    'id' => (int)$user['id'],
    'username' => $user['username'],
    'email' => $user['email'],
    'full_name' => $user['full_name'],
    'role' => $user['role'],
];

header('Location: ../screens/dashboard.php');
exit;


