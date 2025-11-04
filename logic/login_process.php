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
// Reset verification flag each login
unset($_SESSION['identity_verified']);

// Determine next step: if user is nasabah -> require identity verification; else go to onboarding
$isNasabah = false; $hasIdentity = false;
if ($chk = $mysqli->prepare('SELECT id FROM nasabah WHERE created_by = ? LIMIT 1')) {
    $chk->bind_param('i', $_SESSION['user']['id']);
    $chk->execute();
    $chk->store_result();
    $isNasabah = $chk->num_rows > 0;
    $chk->close();
}
if ($isNasabah) {
    if ($c2 = $mysqli->prepare('SELECT id FROM identity_card WHERE user_id = ? LIMIT 1')) {
        $c2->bind_param('i', $_SESSION['user']['id']);
        $c2->execute();
        $c2->store_result();
        $hasIdentity = $c2->num_rows > 0;
        $c2->close();
    }
    if (!$hasIdentity) {
        header('Location: ../screens/virtual_identity.php');
        exit;
    }
    // must verify each login
    header('Location: ../screens/verify_identity.php');
    exit;
}

// Not yet a nasabah -> go to onboarding
header('Location: ../screens/add_nasabah.php');
exit;


