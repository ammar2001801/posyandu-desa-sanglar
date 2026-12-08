<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: config/functions.php
 * Kumpulan Fungsi Pendukung, Helper, Autentikasi & Keamanan
 */

if (!defined('SIPOSYANDU_OB_STARTED')) {
    define('SIPOSYANDU_OB_STARTED', true);
    // Gunakan output buffer tak terbatas (chunk_size=0) agar header & cookie session tidak pernah gagal walau output > 4KB
    ob_start();
}

// Sembunyikan raw PHP error di mode produksi (hosting berbayar / Vercel)
if ((getenv('APP_ENV') ?: '') === 'production' || !empty(getenv('VERCEL'))) {
    @ini_set('display_errors', '0');
    @error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

/**
 * Signed Cookie Session Handler untuk lingkungan serverless (Vercel)
 * agar login, CSRF token, dan flash message bertahan antar-request.
 */
if (!class_exists('SignedCookieSessionHandler')) {
    class SignedCookieSessionHandler implements SessionHandlerInterface {
        private string $cookieName = 'siposyandu_auth';
        private string $secret;
        private bool $isHttps;

        public function __construct(string $secret, bool $isHttps) {
            $this->secret  = $secret;
            $this->isHttps = $isHttps;
            // Hapus otomatis cookie persisten 7-hari versi lama jika masih tersimpan di browser
            if (!empty($_COOKIE['siposyandu_sess']) && !headers_sent()) {
                setcookie('siposyandu_sess', '', [
                    'expires'  => time() - 3600,
                    'path'     => '/',
                    'secure'   => $this->isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
                unset($_COOKIE['siposyandu_sess']);
            }
        }

        public function open(string $path, string $name): bool {
            return true;
        }

        public function close(): bool {
            return true;
        }

        public function read(string $id): string|false {
            if (empty($_COOKIE[$this->cookieName])) {
                return '';
            }
            $raw = $_COOKIE[$this->cookieName];
            $parts = explode('.', $raw, 2);
            if (count($parts) !== 2) {
                return '';
            }
            [$payload, $sig] = $parts;
            $expected = hash_hmac('sha256', $payload, $this->secret);
            if (!hash_equals($expected, $sig)) {
                return '';
            }
            $decoded = base64_decode(strtr($payload, '-_', '+/'), true);
            return ($decoded !== false) ? $decoded : '';
        }

        public function write(string $id, string $data): bool {
            if (headers_sent()) {
                return false;
            }
            if ($data === '') {
                return $this->destroy($id);
            }
            $payload = rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
            $sig     = hash_hmac('sha256', $payload, $this->secret);
            $value   = $payload . '.' . $sig;
            return setcookie($this->cookieName, $value, [
                'expires'  => 0, // Browser Session Cookie: otomatis habis saat browser ditutup
                'path'     => '/',
                'secure'   => $this->isHttps,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        public function destroy(string $id): bool {
            if (!headers_sent()) {
                setcookie($this->cookieName, '', [
                    'expires'  => time() - 3600,
                    'path'     => '/',
                    'secure'   => $this->isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
            }
            unset($_COOKIE[$this->cookieName]);
            return true;
        }

        public function gc(int $max_lifetime): int|false {
            return 0;
        }
    }
}

if (session_status() === PHP_SESSION_NONE) {
    $isVercelEnv   = !empty(getenv('VERCEL')) || !empty($_ENV['VERCEL']) || !empty($_SERVER['VERCEL']);
    $sessionDriver = getenv('SESSION_DRIVER') ?: ($isVercelEnv ? 'cookie' : 'file');

    if ($sessionDriver === 'cookie') {
        $isHttpsReq = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        $appKey = getenv('APP_KEY') ?: 'posyandu-desa-sanglar-default-secret-2026';
        $handler = new SignedCookieSessionHandler($appKey, $isHttpsReq);
        session_set_save_handler($handler, true);
        // Pastikan session_write_close() dipanggil sebelum output buffer di-flush agar setcookie() selalu berhasil
        register_shutdown_function(function () {
            if (session_status() === PHP_SESSION_ACTIVE) {
                @session_write_close();
            }
        });
    } else {
        // Pastikan session cookie file-based juga hanya bertahan selama browser terbuka
        @session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        // Pastikan session save path valid dan writable
        $currentSavePath = session_save_path();
        if (empty($currentSavePath) || !@is_writable($currentSavePath)) {
            $sysTemp = sys_get_temp_dir();
            if (@is_writable($sysTemp)) {
                @session_save_path($sysTemp);
            }
        }
    }
    @session_start();
}

/**
 * Deteksi Base URL secara dinamis dan fleksibel
 */
function base_url($path = '') {
    // Protokol (termasuk dukungan Reverse Proxy HTTPS seperti Vercel / Railway / Cloudflare / ngrok)
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
    $protocol = $isHttps ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Cari letak folder posyandu pada URL jika ada di subfolder (seperti di XAMPP htdocs/posyandu)
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $rootPath = '';
    
    if (preg_match('#^(.*?/posyandu)#i', $scriptName, $matches)) {
        $rootPath = $matches[1];
    } else {
        // Jika dijalankan langsung dari root (misal php -S localhost:8000 atau virtualhost posyandu.test)
        $rootPath = '';
    }
    
    // Jika path diawali slash, hapus agar rapi
    $path = ltrim($path, '/');
    
    if (empty($path)) {
        return rtrim($protocol . $host . $rootPath, '/') . '/';
    }
    return rtrim($protocol . $host . $rootPath, '/') . '/' . $path;
}

/**
 * Sanitasi string input untuk mencegah XSS
 */
function clean($data) {
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Autentikasi Helpers (dengan Idle Timeout 30 Menit)
 */
function is_logged_in() {
    if (empty($_SESSION['user_id'])) {
        return false;
    }
    $idleTimeout = 1800; // 30 menit tidak aktif -> otomatis logout
    $lastActive  = (int)($_SESSION['last_activity'] ?? 0);
    if ($lastActive === 0 || (time() - $lastActive) > $idleTimeout) {
        unset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['nama_lengkap'], $_SESSION['role'], $_SESSION['kader_id'], $_SESSION['last_activity']);
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'           => $_SESSION['user_id'],
        'username'     => $_SESSION['username'],
        'nama_lengkap' => $_SESSION['nama_lengkap'],
        'role'         => $_SESSION['role'],
        'kader_id'     => $_SESSION['kader_id'] ?? null,
    ];
}

function is_admin() {
    return is_logged_in() && ($_SESSION['role'] === 'admin');
}

function require_login() {
    if (!headers_sent()) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: 0');
    }
    if (!is_logged_in()) {
        set_flash('danger', 'Sesi Anda telah berakhir atau Anda belum login. Silakan masuk terlebih dahulu.');
        header('Location: ' . base_url('auth/login.php'));
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        set_flash('warning', 'Akses ditolak! Anda tidak memiliki izin untuk membuka halaman tersebut.');
        header('Location: ' . base_url('modules/dashboard/index.php'));
        exit;
    }
}

/**
 * Flash Message System
 */
function set_flash($type, $message) {
    $_SESSION['flash'] = [
        'type'    => $type, // success, danger, warning, info
        'message' => $message
    ];
}

function display_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $icon = match($flash['type']) {
            'success' => '<i class="bi bi-check-circle-fill me-2 fs-5"></i>',
            'danger'  => '<i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>',
            'warning' => '<i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>',
            default   => '<i class="bi bi-info-circle-fill me-2 fs-5"></i>',
        };
        return '
        <div class="alert alert-' . $flash['type'] . ' alert-dismissible fade show d-flex align-items-center rounded-3 shadow-sm mb-4" role="alert">
            ' . $icon . '
            <div class="flex-grow-1">' . $flash['message'] . '</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
    return '';
}

/**
 * CSRF Protection
 */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            die('Error 403: Token keamanan (CSRF) tidak valid atau sesi telah kedaluwarsa.');
        }
    }
}

/**
 * Format Tanggal Indonesia
 */
function tgl_indo($dateString, $withTime = false) {
    if (empty($dateString) || $dateString === '0000-00-00' || $dateString === '0000-00-00 00:00:00') {
        return '-';
    }
    
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $timestamp = strtotime($dateString);
    $d = date('j', $timestamp);
    $m = (int)date('n', $timestamp);
    $y = date('Y', $timestamp);
    
    $formatted = $d . ' ' . $bulan[$m] . ' ' . $y;
    if ($withTime) {
        $formatted .= ', ' . date('H:i', $timestamp) . ' WIB';
    }
    return $formatted;
}

/**
 * Format Usia Balita Lengkap
 */
function format_usia_lengkap($tanggal_lahir, $target_date = null) {
    if (empty($tanggal_lahir)) return '-';
    $dob = new DateTime($tanggal_lahir);
    $now = new DateTime($target_date ?? 'now');
    $diff = $dob->diff($now);
    
    $tahun = $diff->y;
    $bulan = $diff->m;
    $hari  = $diff->d;
    
    if ($tahun > 0) {
        return "{$tahun} Thn {$bulan} Bln";
    } elseif ($bulan > 0) {
        return "{$bulan} Bulan {$hari} Hari";
    } else {
        return "{$hari} Hari";
    }
}

/**
 * Hitung Usia dalam Satuan Bulan
 */
function hitung_usia_bulan($tanggal_lahir, $target_date = null) {
    if (empty($tanggal_lahir)) return 0;
    $dob = new DateTime($tanggal_lahir);
    $now = new DateTime($target_date ?? 'now');
    $diff = $dob->diff($now);
    return ($diff->y * 12) + $diff->m;
}

/**
 * Logika Estimasi Status Gizi Cerdas Sesuai Standar Kemenkes RI & WHO
 * Berdasarkan umur (bulan), jenis kelamin, berat badan (BB), dan tinggi badan (TB)
 */
function kalkulasi_status_gizi($usia_bulan, $berat_badan, $tinggi_badan, $jenis_kelamin = 'L') {
    // Estimasi standar median WHO/Kemenkes untuk acuan praktis di Posyandu
    if ($usia_bulan <= 6) {
        $tb_standar = 50 + ($usia_bulan * 2.8);
        $bb_standar = 3.3 + ($usia_bulan * 0.75);
    } elseif ($usia_bulan <= 12) {
        $tb_standar = 67 + (($usia_bulan - 6) * 1.5);
        $bb_standar = 7.8 + (($usia_bulan - 6) * 0.3);
    } elseif ($usia_bulan <= 24) {
        $tb_standar = 76 + (($usia_bulan - 12) * 1.0);
        $bb_standar = 9.6 + (($usia_bulan - 12) * 0.22);
    } else {
        $tb_standar = 88 + (($usia_bulan - 24) * 0.65);
        $bb_standar = 12.2 + (($usia_bulan - 24) * 0.17);
    }

    if ($jenis_kelamin === 'P') {
        $tb_standar -= 1.0;
        $bb_standar -= 0.5;
    }

    $sd_tb = ($usia_bulan <= 12) ? 3.0 : 4.0;
    $sd_bb = ($usia_bulan <= 12) ? 1.0 : 1.5;

    $deviasi_tb = ($tinggi_badan - $tb_standar) / $sd_tb; // Z-score TB/U
    $deviasi_bb = ($berat_badan - $bb_standar) / $sd_bb; // Z-score BB/U

    // 1. Deteksi Stunting (Tinggi badan menurut umur < -2 SD)
    if ($deviasi_tb < -2.0) {
        return 'Berisiko Stunting';
    }
    
    // 2. Deteksi Gizi Berdasarkan Berat Badan
    if ($deviasi_bb < -3.0) {
        return 'Gizi Buruk';
    } elseif ($deviasi_bb < -2.0) {
        return 'Gizi Kurang';
    } elseif ($deviasi_bb > 2.0) {
        return 'Obesitas';
    } elseif ($deviasi_bb > 1.3) {
        return 'Gizi Lebih';
    } else {
        return 'Gizi Baik (Normal)';
    }
}

/**
 * Helper HTML Badges
 */
function badge_status_gizi($status) {
    return match($status) {
        'Gizi Baik (Normal)' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-shield-check me-1"></i> Gizi Baik</span>',
        'Berisiko Stunting'   => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-exclamation-triangle-fill me-1"></i> Risiko Stunting</span>',
        'Gizi Kurang'        => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-exclamation-circle me-1"></i> Gizi Kurang</span>',
        'Gizi Buruk'         => '<span class="badge bg-dark-subtle text-danger border border-danger px-2.5 py-1.5 rounded-pill fw-bold"><i class="bi bi-x-octagon-fill me-1"></i> Gizi Buruk</span>',
        'Gizi Lebih'         => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-arrow-up-circle me-1"></i> Gizi Lebih</span>',
        'Obesitas'           => '<span class="badge bg-purple-subtle text-purple border px-2.5 py-1.5 rounded-pill" style="background:#f3e8ff;color:#7e22ce;"><i class="bi bi-heart-pulse me-1"></i> Obesitas</span>',
        default              => '<span class="badge bg-secondary-subtle text-secondary px-2.5 py-1.5 rounded-pill">' . htmlspecialchars($status) . '</span>'
    };
}

function badge_status_hamil($status) {
    return match($status) {
        'Normal' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-check-circle me-1"></i> Normal</span>',
        'Risiko Tinggi (Resti)' => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-exclamation-octagon-fill me-1"></i> Risiko Tinggi</span>',
        'Kekurangan Energi Kronis (KEK)' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-exclamation-triangle me-1"></i> KEK</span>',
        'Melahirkan' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-heart me-1"></i> Melahirkan</span>',
        'Selesai' => '<span class="badge bg-secondary-subtle text-secondary border px-2.5 py-1.5 rounded-pill">Selesai Masa Nifas</span>',
        default => '<span class="badge bg-light text-dark px-2.5 py-1.5 rounded-pill">' . htmlspecialchars($status) . '</span>'
    };
}

function badge_status_kegiatan($status) {
    return match($status) {
        'Akan Datang' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-calendar-event me-1"></i> Akan Datang</span>',
        'Sedang Berjalan' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> Berlangsung</span>',
        'Selesai' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Selesai</span>',
        default => '<span class="badge bg-secondary-subtle text-secondary px-2.5 py-1.5 rounded-pill">' . htmlspecialchars($status) . '</span>'
    };
}

/**
 * Pengaturan Profil Posyandu Dinamis (otomatis auto-create tabel jika belum ada)
 */
function ensure_settings_table(PDO $db): void {
    static $checked = false;
    if ($checked) return;
    $checked = true;

    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'sqlite') {
        $db->exec("CREATE TABLE IF NOT EXISTS pengaturan_posyandu (
            kunci TEXT PRIMARY KEY,
            nilai TEXT NOT NULL DEFAULT ''
        )");
    } else {
        $db->exec("CREATE TABLE IF NOT EXISTS pengaturan_posyandu (
            kunci VARCHAR(64) PRIMARY KEY,
            nilai TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    $defaults = [
        'nama_posyandu' => 'Posyandu Desa Sanglar',
        'nama_desa'     => 'Desa Sanglar',
        'kecamatan'     => 'Kecamatan Reteh',
        'kabupaten'     => 'Kabupaten Indragiri Hilir',
        'alamat'        => 'Balai Posyandu Desa Sanglar',
        'no_wa'         => '0812-8912-3456',
        'jadwal_rutin'  => 'Setiap Hari Rabu Minggu ke-2 & ke-3',
        'nama_ketua'    => 'Ratna Dewi Kusuma',
        'nip_ketua'     => '3201014207900002',
        'nama_bidan'    => 'Sri Wahyuni, A.Md.Keb',
    ];

    $existing = $db->query("SELECT kunci FROM pengaturan_posyandu")->fetchAll(PDO::FETCH_COLUMN);
    $stmt = $db->prepare("INSERT INTO pengaturan_posyandu (kunci, nilai) VALUES (:k, :v)");
    foreach ($defaults as $k => $v) {
        if (!in_array($k, $existing, true)) {
            $stmt->execute([':k' => $k, ':v' => $v]);
        }
    }
}

function get_all_settings(bool $refresh = false): array {
    static $cache = null;
    if ($cache !== null && !$refresh) {
        return $cache;
    }
    $cache = [];
    if (function_exists('get_db')) {
        try {
            global $pdo;
            if ($pdo instanceof PDO) {
                ensure_settings_table($pdo);
                $rows = $pdo->query("SELECT kunci, nilai FROM pengaturan_posyandu")->fetchAll();
                foreach ($rows as $row) {
                    $cache[$row['kunci']] = $row['nilai'];
                }
            }
        } catch (Throwable $e) {
            // fallback ke default jika DB belum terhubung
        }
    }
    return $cache;
}

function get_setting(string $key, string $default = ''): string {
    $all = get_all_settings();
    return isset($all[$key]) && $all[$key] !== '' ? (string)$all[$key] : $default;
}

function save_settings(PDO $db, array $data): void {
    ensure_settings_table($db);
    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'sqlite') {
        $stmt = $db->prepare("INSERT INTO pengaturan_posyandu (kunci, nilai) VALUES (:k, :v) ON CONFLICT(kunci) DO UPDATE SET nilai = excluded.nilai");
    } else {
        $stmt = $db->prepare("INSERT INTO pengaturan_posyandu (kunci, nilai) VALUES (:k, :v) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");
    }
    foreach ($data as $k => $v) {
        $stmt->execute([':k' => $k, ':v' => $v]);
    }
    get_all_settings(true);
}

/**
 * Helper Link Pengingat WhatsApp (format 08xx -> 628xx)
 */
function wa_link(?string $phone, string $message = ''): string {
    $digits = preg_replace('/[^0-9]/', '', (string)$phone);
    if (empty($digits)) {
        return '';
    }
    if (str_starts_with($digits, '0')) {
        $digits = '62' . substr($digits, 1);
    } elseif (!str_starts_with($digits, '62')) {
        $digits = '62' . $digits;
    }
    $url = 'https://wa.me/' . $digits;
    if ($message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }
    return $url;
}

/**
 * Privasi NIK: Samarkan / Transparankan NIK (contoh: 3201••••••••0001)
 */
function mask_nik(?string $nik): string {
    $clean = trim((string)$nik);
    if ($clean === '') {
        return '-';
    }
    $len = strlen($clean);
    if ($len <= 6) {
        return str_repeat('•', $len);
    }
    return substr($clean, 0, 4) . str_repeat('•', max(4, $len - 8)) . substr($clean, -4);
}

/**
 * Render HTML NIK Transparan dengan opsi tombol intip (toggle) untuk kader
 */
function render_nik(?string $nik, bool $allowReveal = false): string {
    $raw = trim((string)$nik);
    if ($raw === '') {
        return '<span class="nik-transparent">-</span>';
    }
    $masked = htmlspecialchars(mask_nik($raw));
    if (!$allowReveal) {
        return '<span class="nik-transparent" title="NIK disamarkan untuk privasi warga">' . $masked . '</span>';
    }
    $full = htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
    return '<span class="nik-transparent-wrap">'
        . '<span class="nik-transparent" data-masked="' . $masked . '" data-full="' . $full . '">' . $masked . '</span>'
        . '<button type="button" class="btn-nik-toggle" onclick="toggleNikVisibility(this)" title="Tampilkan / Sembunyikan NIK">'
        . '<i class="bi bi-eye"></i>'
        . '</button>'
        . '</span>';
}

/**
 * Pastikan tabel Lansia tersedia (otomatis untuk MySQL & SQLite)
 */
function ensure_lansia_tables(PDO $db): void {
    static $checked = false;
    if ($checked) return;
    $checked = true;

    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'sqlite') {
        $db->exec("CREATE TABLE IF NOT EXISTS lansia (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nik TEXT NOT NULL UNIQUE,
            nama_lansia TEXT NOT NULL,
            jenis_kelamin TEXT NOT NULL DEFAULT 'P',
            tempat_lahir TEXT DEFAULT NULL,
            tanggal_lahir TEXT NOT NULL,
            alamat TEXT NOT NULL,
            no_telp TEXT DEFAULT '',
            nama_keluarga TEXT DEFAULT '',
            golongan_darah TEXT DEFAULT '-',
            riwayat_penyakit TEXT DEFAULT 'Tidak Ada',
            status_aktif INTEGER NOT NULL DEFAULT 1,
            tanggal_daftar TEXT NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT DEFAULT CURRENT_TIMESTAMP
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS pemeriksaan_lansia (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            lansia_id INTEGER NOT NULL,
            kader_id INTEGER DEFAULT NULL,
            tanggal_pemeriksaan TEXT NOT NULL,
            berat_badan REAL DEFAULT NULL,
            tinggi_badan REAL DEFAULT NULL,
            imt REAL DEFAULT NULL,
            tekanan_darah TEXT DEFAULT '120/80',
            gula_darah INTEGER DEFAULT NULL,
            kolesterol INTEGER DEFAULT NULL,
            asam_urat REAL DEFAULT NULL,
            status_kesehatan TEXT DEFAULT 'Sehat / Terkontrol',
            keluhan TEXT DEFAULT '-',
            tindakan_saran TEXT DEFAULT '',
            nama_pemeriksa TEXT NOT NULL,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (lansia_id) REFERENCES lansia(id) ON DELETE CASCADE ON UPDATE CASCADE,
            FOREIGN KEY (kader_id) REFERENCES kader(id) ON DELETE SET NULL ON UPDATE CASCADE
        )");
    } else {
        $db->exec("CREATE TABLE IF NOT EXISTS lansia (
            id INT NOT NULL AUTO_INCREMENT,
            nik VARCHAR(20) NOT NULL,
            nama_lansia VARCHAR(100) NOT NULL,
            jenis_kelamin ENUM('L','P') NOT NULL DEFAULT 'P',
            tempat_lahir VARCHAR(50) DEFAULT NULL,
            tanggal_lahir DATE NOT NULL,
            alamat TEXT NOT NULL,
            no_telp VARCHAR(20) DEFAULT '',
            nama_keluarga VARCHAR(100) DEFAULT '',
            golongan_darah VARCHAR(5) DEFAULT '-',
            riwayat_penyakit VARCHAR(255) DEFAULT 'Tidak Ada',
            status_aktif TINYINT(1) NOT NULL DEFAULT 1,
            tanggal_daftar DATE NOT NULL,
            created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uk_nik_lansia (nik)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $db->exec("CREATE TABLE IF NOT EXISTS pemeriksaan_lansia (
            id INT NOT NULL AUTO_INCREMENT,
            lansia_id INT NOT NULL,
            kader_id INT DEFAULT NULL,
            tanggal_pemeriksaan DATE NOT NULL,
            berat_badan DECIMAL(5,1) DEFAULT NULL,
            tinggi_badan DECIMAL(5,1) DEFAULT NULL,
            imt DECIMAL(4,1) DEFAULT NULL,
            tekanan_darah VARCHAR(15) DEFAULT '120/80',
            gula_darah INT DEFAULT NULL,
            kolesterol INT DEFAULT NULL,
            asam_urat DECIMAL(4,1) DEFAULT NULL,
            status_kesehatan VARCHAR(50) DEFAULT 'Sehat / Terkontrol',
            keluhan VARCHAR(255) DEFAULT '-',
            tindakan_saran TEXT,
            nama_pemeriksa VARCHAR(100) NOT NULL,
            created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY fk_periksa_lansia (lansia_id),
            KEY fk_periksa_lansia_kader (kader_id),
            CONSTRAINT fk_periksa_lansia FOREIGN KEY (lansia_id) REFERENCES lansia(id) ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT fk_periksa_lansia_kader FOREIGN KEY (kader_id) REFERENCES kader(id) ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
}

function badge_status_lansia($status) {
    return match($status) {
        'Sehat / Terkontrol' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-shield-check me-1"></i> Sehat / Terkontrol</span>',
        'Hipertensi'         => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-heart-pulse-fill me-1"></i> Hipertensi</span>',
        'Risiko Diabetes'    => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1.5 rounded-pill"><i class="bi bi-droplet-half me-1"></i> Risiko Diabetes</span>',
        'Perlu Rujukan'      => '<span class="badge bg-dark text-white px-2.5 py-1.5 rounded-pill"><i class="bi bi-hospital me-1"></i> Perlu Rujukan</span>',
        default              => '<span class="badge bg-secondary-subtle text-secondary px-2.5 py-1.5 rounded-pill">' . htmlspecialchars((string)$status) . '</span>'
    };
}
