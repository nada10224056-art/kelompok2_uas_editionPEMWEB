<?php
require 'api/middleware.php';

// Memastikan sesi pengguna tersedia
if (session_status() === PHP_SESSION_ACTIVE) {

    // Memeriksa permintaan logout dan token CSRF
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        isset($_SESSION['csrf']) &&
        hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')
    ) {
        // Menghapus seluruh data sesi
        $_SESSION = [];

        // Menghapus cookie sesi
        if (ini_get('session.use_cookies')) {
            $c = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 3600,
                $c['path'],
                $c['domain'],
                $c['secure'],
                $c['httponly']
            );
        }

        // Mengakhiri sesi pengguna
        session_destroy();
    }
}

// Mengarahkan pengguna ke halaman login
header('Location: login.php');
exit;