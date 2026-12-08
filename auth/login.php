<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: auth/login.php
 * Creative Split-Glass Aurora Rose-Pink Login Experience
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/functions.php';

// Jika sudah login, langsung ke dashboard
if (is_logged_in()) {
    header('Location: ' . base_url('modules/dashboard/index.php'));
    exit;
}

$error = '';
$username_input = '';

// Rate limit login sederhana (maks 5 kali gagal, jeda 60 detik)
$maxAttempts = 5;
$lockSeconds = 60;
$lockUntil   = (int)($_SESSION['login_lock_until'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    
    $username_input = clean($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    if ($lockUntil > time()) {
        $sisa = $lockUntil - time();
        $error = "Terlalu banyak percobaan login gagal. Silakan tunggu {$sisa} detik lagi.";
    } elseif (empty($username_input) || empty($password_input)) {
        $error = 'Silakan isi username dan password Anda.';
    } else {
        $db = get_db();
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username AND status = 1 LIMIT 1");
        $stmt->execute([':username' => $username_input]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password_input, $user['password'])) {
            // Reset rate limit & regenerasi ID sesi untuk keamanan
            unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
            @session_regenerate_id(true);

            $_SESSION['user_id']       = $user['id'];
            $_SESSION['username']      = $user['username'];
            $_SESSION['nama_lengkap']  = $user['nama_lengkap'];
            $_SESSION['role']          = $user['role'];
            $_SESSION['kader_id']      = $user['kader_id'];
            $_SESSION['last_activity'] = time();
            
            set_flash('success', 'Selamat datang kembali, <strong>' . htmlspecialchars($user['nama_lengkap']) . '</strong>!');
            header('Location: ' . base_url('modules/dashboard/index.php'));
            exit;
        } else {
            $attempts = (int)($_SESSION['login_attempts'] ?? 0) + 1;
            $_SESSION['login_attempts'] = $attempts;
            if ($attempts >= $maxAttempts) {
                $_SESSION['login_lock_until'] = time() + $lockSeconds;
                $_SESSION['login_attempts'] = 0;
                $error = "Username atau password salah. Terlalu banyak percobaan, silakan tunggu {$lockSeconds} detik.";
            } else {
                $sisaPercobaan = $maxAttempts - $attempts;
                $error = "Username atau password salah! Sisa percobaan: {$sisaPercobaan} kali.";
            }
        }
    }
}
$namaPosyandu = get_setting('nama_posyandu', 'Posyandu Desa Sanglar');
$namaDesa     = get_setting('nama_desa', 'Desa Sanglar');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - <?= htmlspecialchars($namaPosyandu) ?></title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=7.2') ?>">
    
    <style>
        body.login-aurora-body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: radial-gradient(circle at 15% 15%, #fce7f3 0%, transparent 45%),
                        radial-gradient(circle at 85% 85%, #f3e8ff 0%, transparent 45%),
                        radial-gradient(circle at 50% 50%, #fff1f2 0%, transparent 60%),
                        #fff7fb;
            position: relative;
            overflow-x: hidden;
        }

        .login-split-shell {
            width: 100%;
            max-width: 980px;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(26px);
            -webkit-backdrop-filter: blur(26px);
            border: 1px solid rgba(255, 255, 255, 0.95);
            border-radius: 36px;
            box-shadow: 0 32px 70px -18px rgba(219, 39, 119, 0.24), 0 12px 28px -8px rgba(30, 27, 46, 0.06);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        /* Left Creative Aurora Showcase Panel */
        .login-visual-pane {
            background: linear-gradient(142deg, #9d174d 0%, #db2777 38%, #ec4899 72%, #a855f7 100%);
            padding: 2.75rem 2.5rem;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 580px;
        }

        .login-visual-pane::before {
            content: '';
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            top: -110px;
            right: -90px;
            background: radial-gradient(circle, rgba(255,255,255,0.28) 0%, rgba(255,255,255,0) 70%);
            pointer-events: none;
        }

        .login-visual-pane::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            bottom: -95px;
            left: -70px;
            background: radial-gradient(circle, rgba(249,168,212,0.45) 0%, rgba(255,255,255,0) 70%);
            pointer-events: none;
        }

        .float-pill-card {
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.32);
            border-radius: 22px;
            padding: 0.9rem 1.15rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
            transition: transform 0.3s ease, background 0.3s ease;
            animation: gentleBob 6s ease-in-out infinite;
        }
        .float-pill-card:nth-child(2) { animation-delay: -2s; }
        .float-pill-card:nth-child(3) { animation-delay: -4s; }
        .float-pill-card:hover {
            background: rgba(255, 255, 255, 0.24);
            transform: translateX(6px);
        }

        @keyframes gentleBob {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-4px); }
        }

        .float-pill-icon {
            width: 44px;
            height: 44px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.22);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Animated ECG Pulse SVG */
        .ecg-line-svg {
            width: 100%;
            height: 46px;
            opacity: 0.55;
        }
        .ecg-path {
            stroke-dasharray: 420;
            stroke-dashoffset: 420;
            animation: ecgDraw 3.6s linear infinite;
        }
        @keyframes ecgDraw {
            0%   { stroke-dashoffset: 420; opacity: 0.25; }
            55%  { stroke-dashoffset: 0;   opacity: 1; }
            100% { stroke-dashoffset: -420; opacity: 0.2; }
        }

        /* Right Auth Form Pane */
        .login-form-pane {
            padding: 3rem 2.75rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-brand-orb {
            width: 64px;
            height: 64px;
            border-radius: 22px;
            background: linear-gradient(135deg, #fb7185 0%, #ec4899 55%, #a855f7 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            box-shadow: 0 14px 28px -6px rgba(236, 72, 153, 0.48);
        }

        .pill-input-wrap {
            position: relative;
        }
        .pill-input-wrap .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #b0a3c4;
            font-size: 1.1rem;
            transition: color 0.2s ease;
        }
        .pill-input-wrap:focus-within .input-icon {
            color: #ec4899;
        }
        .pill-input-wrap .form-control {
            padding-left: 46px;
            height: 52px;
            border-radius: 18px;
            background: #fffcfe;
        }
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9e93b3;
            font-size: 1.05rem;
            padding: 4px;
        }
        .password-toggle:hover { color: #db2777; }

        @media (max-width: 991.98px) {
            body.login-aurora-body { padding: 1rem; }
            .login-split-shell { border-radius: 28px; max-width: 480px; }
            .login-visual-pane {
                min-height: auto;
                padding: 1.85rem 1.65rem 2.25rem;
                border-radius: 0 0 32px 32px;
            }
            .login-form-pane { padding: 2rem 1.65rem 2.25rem; }
        }
    </style>
</head>
<body class="login-aurora-body">
    <!-- Ambient Floating Orbs -->
    <div class="aurora-bg-orbs" aria-hidden="true">
        <span class="aurora-orb orb-1"></span>
        <span class="aurora-orb orb-2"></span>
        <span class="aurora-orb orb-3"></span>
    </div>

    <div class="login-split-shell">
        <div class="row g-0 align-items-stretch">
            <!-- Left Creative Visual Canvas -->
            <div class="col-lg-6 login-visual-pane">
                <div class="position-relative" style="z-index:2;">
                    <div class="badge-glass mb-3">
                        <span class="pulse-dot"></span>
                        <span>SIPOSYANDU DIGITAL &bull; 2026</span>
                    </div>
                    <h2 class="fw-extrabold text-white mb-2" style="font-size: 1.85rem; line-height: 1.22;">
                        <?= htmlspecialchars($namaPosyandu) ?>
                    </h2>
                    <p class="text-white text-opacity-90 small mb-3" style="max-width: 380px;">
                        Platform pelayanan kesehatan terpadu berbasis digital untuk generasi bebas stunting, ibu hamil sehat, dan lansia bahagia di <?= htmlspecialchars($namaDesa) ?>.
                    </p>

                    <!-- Animated Heartbeat SVG -->
                    <svg class="ecg-line-svg d-none d-lg-block mb-3" viewBox="0 0 400 50" fill="none">
                        <path class="ecg-path" d="M0 28 H95 L112 28 L122 8 L134 44 L146 18 L156 28 H245 L260 28 L270 10 L282 42 L293 20 L304 28 H400" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>

                <!-- Floating Glass Feature Capsules (Desktop) -->
                <div class="d-none d-lg-flex flex-column gap-2.5 position-relative" style="z-index:2;">
                    <div class="float-pill-card">
                        <div class="float-pill-icon"><i class="fa-solid fa-baby"></i></div>
                        <div>
                            <div class="fw-bold small">Deteksi Dini Stunting & KMS</div>
                            <div class="text-white text-opacity-75" style="font-size:0.74rem;">Kalkulasi otomatis Z-Score standar Kemenkes RI</div>
                        </div>
                    </div>
                    <div class="float-pill-card">
                        <div class="float-pill-icon"><i class="fa-solid fa-person-pregnant"></i></div>
                        <div>
                            <div class="fw-bold small">Pemantauan Ibu Hamil (ANC)</div>
                            <div class="text-white text-opacity-75" style="font-size:0.74rem;">Skrining Resti, KEK & pengingat WhatsApp 1-klik</div>
                        </div>
                    </div>
                    <div class="float-pill-card">
                        <div class="float-pill-icon"><i class="fa-solid fa-person-cane"></i></div>
                        <div>
                            <div class="fw-bold small">Posyandu Lansia & Privasi NIK</div>
                            <div class="text-white text-opacity-75" style="font-size:0.74rem;">Cek tensi, gula darah & perlindungan NIK transparan</div>
                        </div>
                    </div>
                </div>

                <div class="d-none d-lg-flex align-items-center justify-content-between pt-3 mt-3 border-top border-white border-opacity-20 small text-white text-opacity-75 position-relative" style="z-index:2;">
                    <span><i class="bi bi-shield-check me-1"></i> Keamanan Sesi Terenkripsi</span>
                    <span>Versi 2.0</span>
                </div>
            </div>

            <!-- Right Sleek Auth Form -->
            <div class="col-lg-6 login-form-pane">
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="login-brand-orb">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <div>
                            <span class="badge bg-pink-subtle text-pink border border-pink-subtle rounded-pill px-2.5 py-1 mb-1" style="font-size:0.68rem;">
                                PORTAL PETUGAS & KADER
                            </span>
                            <h4 class="fw-bold mb-0" style="color: #1e1b2e;">Selamat Datang</h4>
                        </div>
                    </div>
                    <p class="text-muted small mb-0">
                        Silakan masuk menggunakan akun kader atau administrator terdaftar untuk mengelola data pelayanan.
                    </p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2.5 px-3 rounded-4 small d-flex align-items-center mb-3 border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($_GET['logged_out'])): ?>
                    <div class="alert alert-info py-2.5 px-3 rounded-4 small d-flex align-items-center mb-3 border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div>Anda telah berhasil keluar dari sistem. Silakan login kembali jika ingin mengakses dashboard.</div>
                    </div>
                <?php endif; ?>

                <?= display_flash() ?>

                <form method="POST" action="" autocomplete="off">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <div class="pill-input-wrap">
                            <i class="bi bi-person-fill input-icon"></i>
                            <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username petugas" value="<?= htmlspecialchars($username_input) ?>" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <div class="pill-input-wrap">
                            <i class="bi bi-shield-lock-fill input-icon"></i>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan kata sandi" required>
                            <i class="bi bi-eye password-toggle" id="togglePassword" title="Lihat / Sembunyikan Password"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gradient-pink btn-shine w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                    </button>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top border-pink-subtle small">
                        <a href="<?= base_url('') ?>" class="text-decoration-none fw-bold text-pink d-inline-flex align-items-center gap-1">
                            <i class="bi bi-arrow-left-circle-fill"></i> Kembali ke Portal Warga
                        </a>
                        <span class="text-muted" style="font-size:0.75rem;">
                            <i class="bi bi-lock-fill text-pink me-1"></i> Khusus Petugas
                        </span>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    }
</script>
</body>
</html>
