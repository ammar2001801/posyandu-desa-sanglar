<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: auth/login.php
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

            // Login sukses
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role']         = $user['role'];
            $_SESSION['kader_id']     = $user['kader_id'];
            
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Informasi Posyandu Digital</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=6.0') ?>">
    
    <style>
        body {
            background: radial-gradient(circle at 12% 18%, #fce7f3 0%, transparent 45%),
                        radial-gradient(circle at 88% 82%, #f3e8ff 0%, transparent 45%),
                        linear-gradient(135deg, #fff5f9 0%, #fdf2f8 50%, #faf5ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 28px;
            box-shadow: 0 25px 55px -15px rgba(236, 72, 153, 0.22), 0 10px 25px -8px rgba(15, 23, 42, 0.05);
            border: 1px solid #fbcfe8;
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            position: relative;
            transition: transform 0.3s ease;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ec4899 0%, #f472b6 50%, #a855f7 100%);
        }
        .login-header-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #f472b6 0%, #ec4899 55%, #db2777 100%);
            border-radius: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 2rem;
            box-shadow: 0 12px 24px rgba(236, 72, 153, 0.38);
        }
        .form-floating-custom {
            position: relative;
        }
        .form-floating-custom .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.1rem;
        }
        .form-floating-custom .form-control {
            padding-left: 44px;
            height: 50px;
            border-radius: 12px;
        }
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
        }
        .demo-chip {
            cursor: pointer;
            border: 1px dashed #a7f3d0;
            background: #f0fdf4;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.775rem;
            color: #065f46;
            transition: all 0.2s ease;
        }
        .demo-chip:hover {
            background: #dcfce7;
            border-color: #34d399;
        }
    </style>
</head>
<body>

<div class="login-card p-4 p-sm-5">
    <!-- Brand Header -->
    <div class="text-center mb-4">
        <div class="login-header-icon mb-3">
            <i class="fa-solid fa-heart-pulse"></i>
        </div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;"><?= htmlspecialchars(strtoupper($namaPosyandu)) ?></h4>
        <p class="text-muted small mb-0">Sistem Informasi Posyandu & Tumbuh Kembang</p>
    </div>

    <!-- Error Alert -->
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger py-2 px-3 rounded-3 small d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div><?= htmlspecialchars($error) ?></div>
        </div>
    <?php endif; ?>

    <!-- Flash message if any -->
    <?= display_flash() ?>

    <!-- Form Login -->
    <form method="POST" action="" autocomplete="off">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label small fw-semibold text-secondary">Username</label>
            <div class="form-floating-custom">
                <i class="bi bi-person input-icon"></i>
                <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username" value="<?= htmlspecialchars($username_input) ?>" required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-semibold text-secondary">Password</label>
            <div class="form-floating-custom">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                <i class="bi bi-eye password-toggle" id="togglePassword"></i>
            </div>
        </div>

        <button type="submit" class="btn btn-gradient-success btn-shine w-100 py-2.5 fw-semibold shadow-sm mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
        </button>

        <div class="text-center mb-3">
            <a href="<?= base_url('portal.php') ?>" class="small text-decoration-none text-muted">
                <i class="bi bi-globe me-1"></i> Buka Portal Informasi Warga
            </a>
        </div>
    </form>

    <div class="pt-3 border-top text-center">
        <div class="text-muted small">
            <i class="bi bi-shield-lock-fill text-pink me-1"></i> Akses khusus Admin & Kader Posyandu terdaftar
        </div>
    </div>
</div>

<script>
    // Toggle show / hide password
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
