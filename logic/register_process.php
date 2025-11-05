<?php
declare(strict_types=1);

session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../screens/register.php');
    exit;
}

require 'db.php';

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';
$agree = isset($_POST['agree']);

$_SESSION['register_data'] = [
    'username' => $username,
    'email' => $email,
];

$errors = [];

if (strlen($username) < 8) {
    $errors[] = 'Username minimal 8 karakter.';
}
if (strlen($username) > 30) {
    $errors[] = 'Username maksimal 30 karakter.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
}
if (strlen($email) > 100) {
    $errors[] = 'Email maksimal 100 karakter.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password minimal 8 karakter.';
}
if (strlen($password) > 64) {
    $errors[] = 'Password maksimal 64 karakter.';
}

if ($password !== $confirmPassword) {
    $errors[] = 'Konfirmasi password tidak cocok.';
}

if (!$agree) {
    $errors[] = 'Anda harus menyetujui syarat dan ketentuan.';
}

// Validate uniqueness
if (empty($errors)) {
    $stmt = $mysqli->prepare('SELECT username, email FROM users WHERE username = ? OR email = ? LIMIT 1');
    if ($stmt) {
        $stmt->bind_param('ss', $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            if (strcasecmp($row['username'], $username) === 0) {
                $errors[] = 'Username sudah terdaftar.';
            }
            if (strcasecmp($row['email'], $email) === 0) {
                $errors[] = 'Email sudah terdaftar.';
            }
        }
        $stmt->close();
    } else {
        $errors[] = 'Kesalahan server. Coba lagi.';
    }
}

if (!empty($errors)) {
    $_SESSION['register_errors'] = $errors;
    header('Location: ../screens/register.php');
    exit;
}

// Hash password with Argon2id
$hash = password_hash($password, PASSWORD_ARGON2ID, [
    // Defaults are fine; you can tune under server constraints
    // 'memory_cost' => 1<<17, 'time_cost' => 4, 'threads' => 2
]);

// Insert user; full_name not collected in form, reuse username as placeholder
$stmt = $mysqli->prepare('INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)');
if ($stmt) {
    $role = 'admin';
    $full_name = $username;
    $stmt->bind_param('sssss', $username, $email, $hash, $full_name, $role);
    $stmt->execute();
    $stmt->close();
} else {
    $_SESSION['register_errors'] = ['Kesalahan server. Coba lagi.'];
    header('Location: ../screens/register.php');
    exit;
}

unset($_SESSION['register_data']);
$_SESSION['register_success'] = 'Registrasi berhasil. Silakan login.';

header('Location: ../screens/login.php');
exit;


