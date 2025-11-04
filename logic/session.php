<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user']) && isset($_SESSION['user']['id']);
}

function require_login(string $redirectTo = '../screens/login.php'): void {
    if (!is_logged_in()) {
        header('Location: ' . $redirectTo);
        exit;
    }
}

function logout_and_redirect(string $redirectTo = '../screens/login.php'): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    header('Location: ' . $redirectTo);
    exit;
}



