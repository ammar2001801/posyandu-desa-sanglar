<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: auth/logout.php
 * Mengakhiri sesi secara bersih di mode file (Laragon/cPanel) maupun cookie (Vercel)
 */
require_once __DIR__ . '/../config/functions.php';

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');

$_SESSION = [];

// Hapus semua cookie sesi (PHPSESSID, cookie baru siposyandu_auth, dan cookie lama siposyandu_sess)
foreach ([session_name(), 'siposyandu_auth', 'siposyandu_sess'] as $cName) {
    if (!empty($cName)) {
        setcookie($cName, '', [
            'expires'  => time() - 42000,
            'path'     => '/',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE[$cName]);
    }
}

@session_destroy();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Location: ' . base_url('auth/login.php?logged_out=1'));
exit;
