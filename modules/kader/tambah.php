<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kader/tambah.php
 * Tambah Data Kader & Pembuatan Akun Login Sistem
 */
$pageTitle = 'Tambah Kader & Akun';
$activeMenu = 'kader';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

require_admin();

$db = get_db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik           = clean($_POST['nik'] ?? '');
    $nama_kader    = clean($_POST['nama_kader'] ?? '');
    $jenis_kelamin = clean($_POST['jenis_kelamin'] ?? 'P');
    $alamat        = clean($_POST['alamat'] ?? '');
    $no_telp       = clean($_POST['no_telp'] ?? '');
    $jabatan       = clean($_POST['jabatan'] ?? 'Kader Posyandu');
    
    // Akun Pengguna
    $username      = clean($_POST['username'] ?? '');
    $password      = $_POST['password'] ?? '';
    $role          = clean($_POST['role'] ?? 'kader');

    if (empty($nik) || empty($nama_kader) || empty($no_telp) || empty($alamat) || empty($username) || empty($password)) {
        $error = 'Harap isi semua kolom identitas dan akun pengguna.';
    } else {
        // Cek NIK kader
        $stmtCheckNik = $db->prepare("SELECT id FROM kader WHERE nik = :nik LIMIT 1");
        $stmtCheckNik->execute([':nik' => $nik]);

        // Cek Username
        $stmtCheckUser = $db->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $stmtCheckUser->execute([':username' => $username]);

        if ($stmtCheckNik->fetch()) {
            $error = "NIK <strong>{$nik}</strong> sudah terdaftar sebagai kader!";
        } elseif ($stmtCheckUser->fetch()) {
            $error = "Username <strong>{$username}</strong> sudah digunakan. Pilih username lain!";
        } else {
            try {
                $db->beginTransaction();

                // 1. Simpan Data Kader
                $sqlKader = "INSERT INTO kader (nik, nama_kader, jenis_kelamin, alamat, no_telp, jabatan, status_aktif) 
                             VALUES (:nik, :nama, :jk, :alamat, :telp, :jabatan, 1)";
                $stmtKader = $db->prepare($sqlKader);
                $stmtKader->execute([
                    ':nik'     => $nik,
                    ':nama'    => $nama_kader,
                    ':jk'      => $jenis_kelamin,
                    ':alamat'  => $alamat,
                    ':telp'    => $no_telp,
                    ':jabatan' => $jabatan
                ]);
                $kaderId = $db->lastInsertId();

                // 2. Simpan Akun User
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                $sqlUser = "INSERT INTO users (kader_id, username, password, nama_lengkap, role, status) 
                            VALUES (:kader_id, :username, :password, :nama, :role, 1)";
                $stmtUser = $db->prepare($sqlUser);
                $stmtUser->execute([
                    ':kader_id' => $kaderId,
                    ':username' => $username,
                    ':password' => $hashedPassword,
                    ':nama'     => $nama_kader,
                    ':role'     => $role
                ]);

                $db->commit();

                set_flash('success', "Kader <strong>{$nama_kader}</strong> dan akun @<strong>{$username}</strong> berhasil didaftarkan!");
                header('Location: ' . base_url('modules/kader/index.php'));
                exit;

            } catch (Exception $e) {
                $db->rollBack();
                $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <!-- Page Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1 fs-sm">
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/dashboard/index.php') ?>" class="text-muted text-decoration-none">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/kader/index.php') ?>" class="text-muted text-decoration-none">Manajemen Kader</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Registrasi Kader</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-user-plus"></i>
                    </span>
                    Tambah Kader & Akun Petugas
                </h3>
                <p class="text-muted mb-0">Daftarkan petugas Posyandu beserta hak akses akun login ke dalam sistem.</p>
            </div>
            <a href="<?= base_url('modules/kader/index.php') ?>" class="btn btn-glass-dark">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-4 shadow-sm mb-4 border-0 p-3" role="alert">
                <div class="rounded-circle bg-danger text-white p-2 me-3 d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Terjadi Kesalahan</h6>
                    <small><?= $error ?></small>
                </div>
            </div>
        <?php endif; ?>

        <!-- Modern Card Form Wrapper -->
        <div class="card-form-wrapper">
            <form method="POST" action="">
                <?= csrf_field() ?>

                <!-- Section 1: Biodata Kader -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-id-badge"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Biodata & Keanggotaan Kader</h5>
                        <p class="form-section-desc">Identitas diri, jabatan struktural posyandu, dan nomor kontak.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-address-card text-muted"></i> Nomor Induk Kependudukan (NIK)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-badge field-icon"></i>
                                <input type="text" name="nik" class="form-control" placeholder="16 digit NIK kader" maxlength="16" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-signature text-muted"></i> Nama Lengkap & Gelar</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-heart field-icon"></i>
                                <input type="text" name="nama_kader" class="form-control" placeholder="Contoh: Sri Wahyuni, A.Md.Keb" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-venus-mars text-muted"></i> Jenis Kelamin</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-gender-ambiguous field-icon"></i>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="P">Perempuan (P)</option>
                                    <option value="L">Laki-laki (L)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-whatsapp text-success"></i> No. HP / WhatsApp</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_telp" class="form-control" placeholder="0812xxxxxxxx" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-award text-muted"></i> Jabatan di Posyandu</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-briefcase field-icon"></i>
                                <select name="jabatan" class="form-select" required>
                                    <option value="Kader Posyandu">Kader Posyandu</option>
                                    <option value="Ketua Posyandu">Ketua Posyandu</option>
                                    <option value="Sekretaris">Sekretaris</option>
                                    <option value="Bendahara">Bendahara</option>
                                    <option value="Kader Balita">Kader Balita</option>
                                    <option value="Kader Ibu Hamil">Kader Ibu Hamil</option>
                                    <option value="Bidan Desa">Bidan Desa</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-house-door text-muted"></i> Alamat Domisili Tinggal</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat domisili lengkap" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Akun Login -->
                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#e0f2fe;color:#0284c7;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Kredensial Akun Login Sistem</h5>
                        <p class="form-section-desc">Username, kata sandi, dan tingkat otorisasi hak akses (Role).</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-at text-muted"></i> Username Akun</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-fill-lock field-icon"></i>
                                <input type="text" name="username" class="form-control" placeholder="Contoh: kader_sri" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-key text-muted"></i> Password Akun</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-lock-fill field-icon"></i>
                                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-shield text-muted"></i> Hak Akses (Role)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-shield-lock field-icon"></i>
                                <select name="role" class="form-select fw-semibold" required>
                                    <option value="kader">Kader (Pelayanan & Input Data)</option>
                                    <option value="admin">Administrator (Akses Penuh Seluruh Sistem)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Password dienkripsi dengan bcrypt hash standar keamanan tinggi
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/kader/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Daftarkan Kader & Buat Akun
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
                    <a href="<?= base_url('modules/kader/index.php') ?>" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="bi bi-save me-1"></i> Simpan Kader & Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
