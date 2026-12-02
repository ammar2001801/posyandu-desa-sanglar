<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: config/database.php
 * Koneksi Database Dual-Mode: MySQL (Laragon/XAMPP/Cloud) & SQLite (Vercel Serverless)
 */

$isVercel     = !empty(getenv('VERCEL')) || !empty($_ENV['VERCEL']) || !empty($_SERVER['VERCEL']);
$dbConnection = getenv('DB_CONNECTION') ?: ($isVercel && empty(getenv('DB_HOST')) ? 'sqlite' : 'mysql');

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

if ($dbConnection === 'sqlite') {
    $sourceSqlite = __DIR__ . '/../database/posyandu.sqlite';
    $targetSqlite = getenv('DB_DATABASE') ?: ($isVercel ? '/tmp/posyandu.sqlite' : $sourceSqlite);

    try {
        if ($targetSqlite !== $sourceSqlite && file_exists($sourceSqlite)) {
            if (!file_exists($targetSqlite) || filesize($targetSqlite) < 4096) {
                $targetDir = dirname($targetSqlite);
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                @copy($sourceSqlite, $targetSqlite);
            }
        }

        $pdo = new PDO("sqlite:" . $targetSqlite, null, null, $options);
        $pdo->exec('PRAGMA foreign_keys = ON;');
    } catch (PDOException $e) {
        $db_error_message = $e->getMessage();
        $pdo = null;
    }
} else {
    $host     = getenv('DB_HOST') ?: '127.0.0.1';
    $port     = getenv('DB_PORT') ?: '3306';
    $dbname   = getenv('DB_NAME') ?: 'db_posyandu';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
    $useSsl   = filter_var(getenv('DB_SSL') ?: 'false', FILTER_VALIDATE_BOOLEAN);

    try {
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        if ($useSsl && defined('PDO::MYSQL_ATTR_SSL_CA')) {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }
        $pdo = new PDO($dsn, $username, $password, $options);
    } catch (PDOException $e) {
        // Jika database db_posyandu belum dibuat di MySQL, auto-create & import otomatis
        if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
            try {
                $pdoInit = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]);
                $sqlFile = __DIR__ . '/../database/db_posyandu.sql';
                if (file_exists($sqlFile)) {
                    $pdoInit->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $pdoInit->exec("USE `{$dbname}`");
                    $sqlContent = file_get_contents($sqlFile);
                    $pdoInit->exec($sqlContent);
                    // Hubungkan kembali
                    $pdo = new PDO($dsn, $username, $password, $options);
                } else {
                    $db_error_message = $e->getMessage();
                    $pdo = null;
                }
            } catch (Exception $ex) {
                $db_error_message = $ex->getMessage();
                $pdo = null;
            }
        } else {
            $db_error_message = $e->getMessage();
            $pdo = null;
        }
    }
}

/**
 * Fungsi untuk mendapatkan instance PDO aktif
 */
function get_db() {
    global $pdo, $db_error_message;
    if ($pdo === null) {
        // Tampilkan halaman informasi jika database belum siap
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Koneksi Database Posyandu</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
            <style>
                body { font-family: 'Poppins', sans-serif; background-color: #f0fdf4; color: #1e293b; }
                .card { border-radius: 16px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
                .btn-success { background-color: #10b981; border-color: #10b981; }
            </style>
        </head>
        <body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
            <div class="card p-4 p-md-5 max-w-lg w-100" style="max-width: 620px;">
                <div class="text-center mb-4">
                    <div class="bg-warning-subtle text-warning d-inline-flex p-3 rounded-circle mb-3">
                        <svg width="40" height="40" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                        </svg>
                    </div>
                    <h4 class="fw-bold text-dark">Database Belum Terhubung</h4>
                    <p class="text-muted">Aplikasi tidak dapat terhubung ke database <code>db_posyandu</code> pada MySQL lokal Anda.</p>
                </div>
                <div class="alert alert-danger py-2 mb-4 small">
                    <strong>Pesan Sistem:</strong> <?= htmlspecialchars($db_error_message ?? 'Unknown error') ?>
                </div>
                <div class="bg-light p-3 rounded-3 mb-4">
                    <h6 class="fw-bold mb-2">Panduan Cepat Mengaktifkan:</h6>
                    <ol class="small mb-0 ps-3">
                        <li>Buka aplikasi <strong>XAMPP</strong> atau <strong>Laragon</strong>.</li>
                        <li>Klik <strong>Start</strong> pada modul <strong>Apache</strong> dan <strong>MySQL</strong>.</li>
                        <li>Buka <strong>phpMyAdmin</strong> (<a href="http://localhost/phpmyadmin" target="_blank">http://localhost/phpmyadmin</a>).</li>
                        <li>Buat database baru bernama <code>db_posyandu</code>.</li>
                        <li>Import file SQL: <code>database/db_posyandu.sql</code> yang sudah disediakan dalam proyek ini.</li>
                    </ol>
                </div>
                <div class="d-grid gap-2">
                    <button onclick="window.location.reload();" class="btn btn-success py-2 fw-medium">
                        Coba Sambungkan Kembali
                    </button>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
    return $pdo;
}
