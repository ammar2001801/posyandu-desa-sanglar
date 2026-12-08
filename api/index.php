<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL - DESA SANGLAR
 * File: api/index.php
 * Front Controller untuk Vercel Serverless (vercel-php@0.7.1)
 */

$_ENV['VERCEL']    = '1';
$_SERVER['VERCEL'] = '1';
putenv('VERCEL=1');

$projectRoot = realpath(__DIR__ . '/..');

// 1. Siapkan database SQLite di /tmp agar writable pada serverless Vercel
if ((getenv('DB_CONNECTION') ?: 'sqlite') === 'sqlite') {
    $sourceDb = $projectRoot . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'posyandu.sqlite';
    $targetDb = getenv('DB_DATABASE') ?: '/tmp/posyandu.sqlite';

    if (file_exists($sourceDb) && (!file_exists($targetDb) || filesize($targetDb) < 4096)) {
        @copy($sourceDb, $targetDb);
    }

    $_ENV['DB_DATABASE']    = $targetDb;
    $_SERVER['DB_DATABASE'] = $targetDb;
    putenv("DB_DATABASE={$targetDb}");
}

// 2. Parse URI request
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$uriPath    = parse_url($requestUri, PHP_URL_PATH) ?: '/';
$uriPath    = '/' . ltrim($uriPath, '/');

// 3. Layani file statis dari folder /assets/
if (str_starts_with($uriPath, '/assets/')) {
    $assetsRoot = realpath($projectRoot . DIRECTORY_SEPARATOR . 'assets');
    $candidate  = realpath($projectRoot . DIRECTORY_SEPARATOR . ltrim($uriPath, '/'));

    if ($assetsRoot && $candidate && is_file($candidate) && str_starts_with($candidate, $assetsRoot . DIRECTORY_SEPARATOR)) {
        $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        $mimeTypes = [
            'css'   => 'text/css; charset=utf-8',
            'js'    => 'application/javascript; charset=utf-8',
            'svg'   => 'image/svg+xml',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'webp'  => 'image/webp',
            'ico'   => 'image/x-icon',
            'woff'  => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf'   => 'font/ttf',
        ];
        header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
        header('Cache-Control: public, max-age=86400');
        readfile($candidate);
        exit;
    }

    http_response_code(404);
    echo 'Asset not found';
    exit;
}

// 4. Tentukan target file PHP yang diizinkan (termasuk clean routes /login, /admin, /logout)
$cleanPath = rtrim($uriPath, '/');
if ($uriPath === '/' || $uriPath === '') {
    $uriPath = '/index.php';
} elseif ($cleanPath === '/login' || $cleanPath === '/admin') {
    $uriPath = '/auth/login.php';
} elseif ($cleanPath === '/logout') {
    $uriPath = '/auth/logout.php';
} elseif (str_ends_with($uriPath, '/')) {
    $uriPath .= 'index.php';
}

$targetFile = realpath($projectRoot . DIRECTORY_SEPARATOR . ltrim($uriPath, '/'));

$allowedRootFiles = [
    realpath($projectRoot . DIRECTORY_SEPARATOR . 'index.php'),
    realpath($projectRoot . DIRECTORY_SEPARATOR . 'portal.php'),
];
$allowedDirs = [
    realpath($projectRoot . DIRECTORY_SEPARATOR . 'auth'),
    realpath($projectRoot . DIRECTORY_SEPARATOR . 'modules'),
];

$isAllowed = false;
if ($targetFile && is_file($targetFile) && strtolower(pathinfo($targetFile, PATHINFO_EXTENSION)) === 'php') {
    if (in_array($targetFile, $allowedRootFiles, true)) {
        $isAllowed = true;
    } else {
        foreach ($allowedDirs as $dir) {
            if ($dir && str_starts_with($targetFile, $dir . DIRECTORY_SEPARATOR)) {
                $isAllowed = true;
                break;
            }
        }
    }
}

if (!$isAllowed) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>404 - Halaman Tidak Ditemukan</title></head><body style="font-family:sans-serif;text-align:center;padding:4rem;"><h2>404 - Halaman Tidak Ditemukan</h2><p><a href="/portal.php">Kembali ke Beranda Posyandu Desa Sanglar</a></p></body></html>';
    exit;
}

// 5. Sesuaikan SCRIPT_NAME & working directory agar base_url() dan include relatif berjalan akurat
$_SERVER['SCRIPT_NAME'] = $uriPath;
$_SERVER['PHP_SELF']    = $uriPath;
chdir(dirname($targetFile));

require $targetFile;
