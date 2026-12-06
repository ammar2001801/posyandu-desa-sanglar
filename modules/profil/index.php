<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/profil/index.php
 * Profil Akun & Ganti Password (Admin & Kader)
 */
$pageTitle  = 'Profil & Ganti Password';
$activeMenu = 'profil';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$stmtUser = $db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmtUser->execute([':id' => $user['id']]);
$account = $stmtUser->fetch();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action_type'] ?? '';

    if ($action === 'update_profile') {
        $namaBaru = clean($_POST['nama_lengkap'] ?? '');
        if (empty($namaBaru)) {
            $error = 'Nama lengkap tidak boleh kosong.';
        } else {
            $db->prepare("UPDATE users SET nama_lengkap = :nama WHERE id = :id")
               ->execute([':nama' => $namaBaru, ':id' => $user['id']]);
            $_SESSION['nama_lengkap'] = $namaBaru;
            set_flash('success', 'Nama profil berhasil diperbarui!');
            header('Location: ' . base_url('modules/profil/index.php'));
            exit;
        }
    } elseif ($action === 'change_password') {
        $oldPass  = $_POST['password_lama'] ?? '';
        $newPass  = $_POST['password_baru'] ?? '';
        $confPass = $_POST['konfirmasi_password'] ?? '';

        if (empty($oldPass) || empty($newPass) || empty($confPass)) {
            $error = 'Harap isi kata sandi lama, kata sandi baru, dan konfirmasinya.';
        } elseif (!password_verify($oldPass, $account['password'])) {
            $error = 'Kata sandi lama yang Anda masukkan salah!';
        } elseif (strlen($newPass) < 6) {
            $error = 'Kata sandi baru minimal 6 karakter agar aman.';
        } elseif ($newPass !== $confPass) {
            $error = 'Konfirmasi kata sandi baru tidak cocok.';
        } else {
            $hashed = password_hash($newPass, PASSWORD_BCRYPT);
            $db->prepare("UPDATE users SET password = :pass WHERE id = :id")
               ->execute([':pass' => $hashed, ':id' => $user['id']]);
            set_flash('success', 'Kata sandi Anda berhasil diubah! Gunakan kata sandi baru saat login berikutnya.');
            header('Location: ' . base_url('modules/profil/index.php'));
            exit;
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-9 col-xl-8">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-success p-2" style="width:42px;height:42px;background:#ecfdf5;">
                        <i class="bi bi-person-lock"></i>
                    </span>
                    Profil Akun & Keamanan
                </h3>
                <p class="text-muted mb-0">Kelola nama tampilan dan ubah kata sandi akun Anda secara mandiri.</p>
            </div>
            <a href="<?= base_url('modules/dashboard/index.php') ?>" class="btn btn-glass-dark">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-4 shadow-sm mb-4 border-0 p-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <!-- Form 1: Info Akun -->
        <div class="card-form-wrapper mb-4">
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="action_type" value="update_profile">

                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Informasi Akun Aktif</h5>
                        <p class="form-section-desc">Username <strong>@<?= htmlspecialchars($account['username']) ?></strong> &bull; Hak Akses: <span class="text-uppercase fw-semibold"><?= htmlspecialchars($account['role']) ?></span></p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-person text-muted"></i> Nama Lengkap Tampilan</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-circle field-icon"></i>
                                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($account['nama_lengkap']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-gradient-success btn-shine w-100" style="height:48px;">
                            <i class="bi bi-check2-circle"></i> Simpan Nama
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Form 2: Ganti Password -->
        <div class="card-form-wrapper">
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="action_type" value="change_password">

                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#ffe4e6;color:#e11d48;">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Ganti Kata Sandi (Password)</h5>
                        <p class="form-section-desc">Disarankan mengganti kata sandi bawaan sebelum website digunakan di hosting berbayar.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-key text-muted"></i> Kata Sandi Lama</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-lock field-icon"></i>
                                <input type="password" name="password_lama" class="form-control" placeholder="Masukkan kata sandi saat ini" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-key-fill text-muted"></i> Kata Sandi Baru</span>
                                <span class="badge-required">Min. 6 Karakter</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-shield-plus field-icon"></i>
                                <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" minlength="6" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-check2-square text-muted"></i> Ulangi Kata Sandi Baru</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-shield-check field-icon"></i>
                                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ketik ulang kata sandi baru" minlength="6" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-3 border-top">
                    <button type="submit" class="btn btn-gradient-rose btn-shine px-4 py-2">
                        <i class="bi bi-key-fill"></i> Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
