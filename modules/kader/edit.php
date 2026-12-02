<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kader/edit.php
 * Ubah Data Kader & Akun
 */
$pageTitle = 'Edit Kader & Akun';
$activeMenu = 'kader';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

require_admin();

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("
    SELECT k.*, u.id as user_id, u.username, u.role, u.status as user_status 
    FROM kader k 
    LEFT JOIN users u ON u.kader_id = k.id 
    WHERE k.id = :id LIMIT 1
");
$stmt->execute([':id' => $id]);
$kader = $stmt->fetch();

if (!$kader) {
    set_flash('danger', 'Data kader tidak ditemukan!');
    header('Location: ' . base_url('modules/kader/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik           = clean($_POST['nik'] ?? '');
    $nama_kader    = clean($_POST['nama_kader'] ?? '');
    $jenis_kelamin = clean($_POST['jenis_kelamin'] ?? 'P');
    $alamat        = clean($_POST['alamat'] ?? '');
    $no_telp       = clean($_POST['no_telp'] ?? '');
    $jabatan       = clean($_POST['jabatan'] ?? 'Kader Posyandu');
    $status_aktif  = (int)($_POST['status_aktif'] ?? 1);
    
    // Akun Pengguna
    $username      = clean($_POST['username'] ?? '');
    $password      = $_POST['password'] ?? '';
    $role          = clean($_POST['role'] ?? 'kader');

    if (empty($nik) || empty($nama_kader) || empty($no_telp) || empty($alamat) || empty($username)) {
        $error = 'Harap isi semua kolom identitas dan username.';
    } else {
        // Cek duplikasi NIK kader lain
        $stmtCheckNik = $db->prepare("SELECT id FROM kader WHERE nik = :nik AND id != :id LIMIT 1");
        $stmtCheckNik->execute([':nik' => $nik, ':id' => $id]);

        // Cek duplikasi username user lain
        $stmtCheckUser = $db->prepare("SELECT id FROM users WHERE username = :username AND (kader_id != :kader_id OR kader_id IS NULL) LIMIT 1");
        $stmtCheckUser->execute([':username' => $username, ':kader_id' => $id]);

        if ($stmtCheckNik->fetch()) {
            $error = "NIK <strong>{$nik}</strong> sudah digunakan oleh kader lain!";
        } elseif ($stmtCheckUser->fetch()) {
            $error = "Username <strong>{$username}</strong> sudah digunakan oleh akun lain!";
        } else {
            try {
                $db->beginTransaction();

                // 1. Update data kader
                $sqlKader = "UPDATE kader SET 
                    nik = :nik,
                    nama_kader = :nama,
                    jenis_kelamin = :jk,
                    alamat = :alamat,
                    no_telp = :telp,
                    jabatan = :jabatan,
                    status_aktif = :status
                    WHERE id = :id";
                $stmtKader = $db->prepare($sqlKader);
                $stmtKader->execute([
                    ':nik'     => $nik,
                    ':nama'    => $nama_kader,
                    ':jk'      => $jenis_kelamin,
                    ':alamat'  => $alamat,
                    ':telp'    => $no_telp,
                    ':jabatan' => $jabatan,
                    ':status'  => $status_aktif,
                    ':id'      => $id
                ]);

                // 2. Update akun user jika ada
                if ($kader['user_id']) {
                    $paramsUser = [
                        ':username' => $username,
                        ':nama'     => $nama_kader,
                        ':role'     => $role,
                        ':status'   => $status_aktif,
                        ':uid'      => $kader['user_id']
                    ];

                    $sqlUser = "UPDATE users SET username = :username, nama_lengkap = :nama, role = :role, status = :status";
                    if (!empty($password)) {
                        $sqlUser .= ", password = :password";
                        $paramsUser[':password'] = password_hash($password, PASSWORD_BCRYPT);
                    }
                    $sqlUser .= " WHERE id = :uid";

                    $stmtUser = $db->prepare($sqlUser);
                    $stmtUser->execute($paramsUser);
                } else {
                    // Buat akun baru jika sebelumnya belum punya
                    $passToUse = !empty($password) ? $password : 'kader123';
                    $sqlNewUser = "INSERT INTO users (kader_id, username, password, nama_lengkap, role, status) 
                                   VALUES (:kader_id, :username, :password, :nama, :role, :status)";
                    $stmtNewUser = $db->prepare($sqlNewUser);
                    $stmtNewUser->execute([
                        ':kader_id' => $id,
                        ':username' => $username,
                        ':password' => password_hash($passToUse, PASSWORD_BCRYPT),
                        ':nama'     => $nama_kader,
                        ':role'     => $role,
                        ':status'   => $status_aktif
                    ]);
                }

                $db->commit();

                set_flash('success', "Data kader <strong>{$nama_kader}</strong> berhasil diperbarui!");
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
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Edit Kader</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-user-pen"></i>
                    </span>
                    Edit Data Kader & Akun Petugas
                </h3>
                <p class="text-muted mb-0">Perbarui profil jabatan, status aktif, dan kata sandi kader: <strong class="text-dark"><?= htmlspecialchars($kader['nama_kader']) ?></strong></p>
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
                                <input type="text" name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($kader['nik']) ?>" required>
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
                                <input type="text" name="nama_kader" class="form-control" value="<?= htmlspecialchars($kader['nama_kader']) ?>" required>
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
                                    <option value="P" <?= ($kader['jenis_kelamin'] === 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                                    <option value="L" <?= ($kader['jenis_kelamin'] === 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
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
                                <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($kader['no_telp']) ?>" required>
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
                                    <option value="Kader Posyandu" <?= ($kader['jabatan'] === 'Kader Posyandu') ? 'selected' : '' ?>>Kader Posyandu</option>
                                    <option value="Ketua Posyandu" <?= ($kader['jabatan'] === 'Ketua Posyandu') ? 'selected' : '' ?>>Ketua Posyandu</option>
                                    <option value="Sekretaris" <?= ($kader['jabatan'] === 'Sekretaris') ? 'selected' : '' ?>>Sekretaris</option>
                                    <option value="Bendahara" <?= ($kader['jabatan'] === 'Bendahara') ? 'selected' : '' ?>>Bendahara</option>
                                    <option value="Kader Balita" <?= ($kader['jabatan'] === 'Kader Balita') ? 'selected' : '' ?>>Kader Balita</option>
                                    <option value="Kader Ibu Hamil" <?= ($kader['jabatan'] === 'Kader Ibu Hamil') ? 'selected' : '' ?>>Kader Ibu Hamil</option>
                                    <option value="Bidan Desa" <?= ($kader['jabatan'] === 'Bidan Desa') ? 'selected' : '' ?>>Bidan Desa</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-house-door text-muted"></i> Alamat Domisili Tinggal</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($kader['alamat']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-activity text-muted"></i> Status Kader</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-check-circle field-icon"></i>
                                <select name="status_aktif" class="form-select">
                                    <option value="1" <?= ($kader['status_aktif'] == 1) ? 'selected' : '' ?>>Aktif Melayani</option>
                                    <option value="0" <?= ($kader['status_aktif'] == 0) ? 'selected' : '' ?>>Nonaktif / Purna Tugas</option>
                                </select>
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
                        <p class="form-section-desc">Username, ganti kata sandi baru (opsional), dan perbarui hak akses (Role).</p>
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
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($kader['username'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-key text-muted"></i> Password Baru (Opsional)</span>
                                <span class="badge-optional">Kosongkan jika tetap</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-lock-fill field-icon"></i>
                                <input type="password" name="password" class="form-control" placeholder="Isi untuk ganti sandi baru">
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
                                    <option value="kader" <?= ($kader['role'] === 'kader') ? 'selected' : '' ?>>Kader (Pelayanan & Input Data)</option>
                                    <option value="admin" <?= ($kader['role'] === 'admin') ? 'selected' : '' ?>>Administrator (Akses Penuh)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Perubahan data kader tersimpan aman
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/kader/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
                    <a href="<?= base_url('modules/kader/index.php') ?>" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
