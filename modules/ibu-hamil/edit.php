<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/ibu-hamil/edit.php
 * Ubah Data Ibu Hamil
 */
$pageTitle = 'Edit Data Ibu Hamil';
$activeMenu = 'ibu-hamil';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM ibu_hamil WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$bumil = $stmt->fetch();

if (!$bumil) {
    set_flash('danger', 'Data ibu hamil tidak ditemukan!');
    header('Location: ' . base_url('modules/ibu-hamil/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik               = clean($_POST['nik'] ?? '');
    $nama_ibu          = clean($_POST['nama_ibu'] ?? '');
    $nama_suami        = clean($_POST['nama_suami'] ?? '');
    $tempat_lahir      = clean($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir     = clean($_POST['tanggal_lahir'] ?? '');
    $usia_kehamilan    = (int)($_POST['usia_kehamilan'] ?? 0);
    $hpl               = clean($_POST['hpl'] ?? '');
    $alamat            = clean($_POST['alamat'] ?? '');
    $no_telp           = clean($_POST['no_telp'] ?? '');
    $golongan_darah    = clean($_POST['golongan_darah'] ?? '-');
    $tinggi_badan      = (float)($_POST['tinggi_badan'] ?? 155.0);
    $status_kehamilan  = clean($_POST['status_kehamilan'] ?? 'Normal');
    $catatan_kesehatan = clean($_POST['catatan_kesehatan'] ?? '');

    if (empty($nik) || empty($nama_ibu) || empty($tanggal_lahir) || empty($hpl) || empty($alamat) || empty($no_telp)) {
        $error = 'Harap lengkapi semua kolom yang bertanda bintang (*).';
    } else {
        // Cek duplikasi NIK selain dirinya
        $stmtCheck = $db->prepare("SELECT id FROM ibu_hamil WHERE nik = :nik AND id != :id LIMIT 1");
        $stmtCheck->execute([':nik' => $nik, ':id' => $id]);
        if ($stmtCheck->fetch()) {
            $error = "NIK <strong>{$nik}</strong> sudah digunakan oleh data ibu hamil lain!";
        } else {
            $sqlUpdate = "UPDATE ibu_hamil SET 
                nik = :nik,
                nama_ibu = :nama_ibu,
                nama_suami = :nama_suami,
                tempat_lahir = :tempat_lahir,
                tanggal_lahir = :tanggal_lahir,
                usia_kehamilan = :usia_kehamilan,
                hpl = :hpl,
                alamat = :alamat,
                no_telp = :no_telp,
                golongan_darah = :golongan_darah,
                tinggi_badan = :tinggi_badan,
                status_kehamilan = :status_kehamilan,
                catatan_kesehatan = :catatan_kesehatan
                WHERE id = :id";
            
            $stmtUpdate = $db->prepare($sqlUpdate);
            $success = $stmtUpdate->execute([
                ':nik'               => $nik,
                ':nama_ibu'          => $nama_ibu,
                ':nama_suami'        => $nama_suami,
                ':tempat_lahir'      => $tempat_lahir,
                ':tanggal_lahir'     => $tanggal_lahir,
                ':usia_kehamilan'    => $usia_kehamilan,
                ':hpl'               => $hpl,
                ':alamat'            => $alamat,
                ':no_telp'           => $no_telp,
                ':golongan_darah'    => $golongan_darah,
                ':tinggi_badan'      => $tinggi_badan,
                ':status_kehamilan'  => $status_kehamilan,
                ':catatan_kesehatan' => $catatan_kesehatan,
                ':id'                => $id
            ]);

            if ($success) {
                set_flash('success', "Data ibu hamil <strong>{$nama_ibu}</strong> berhasil diperbarui!");
                header('Location: ' . base_url('modules/ibu-hamil/index.php'));
                exit;
            } else {
                $error = 'Gagal memperbarui data ibu hamil.';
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="text-muted text-decoration-none">Ibu Hamil</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Edit Data</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-rose-subtle text-danger p-2" style="width:42px;height:42px;background:#ffe4e6;color:#e11d48;">
                        <i class="fa-solid fa-person-pregnant"></i>
                    </span>
                    Edit Data Ibu Hamil
                </h3>
                <p class="text-muted mb-0">Perbarui kondisi kehamilan dan riwayat medis: <strong class="text-dark"><?= htmlspecialchars($bumil['nama_ibu']) ?></strong></p>
            </div>
            <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="btn btn-glass-dark">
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

                <!-- Section 1: Identitas Ibu Hamil -->
                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#ffe4e6;color:#e11d48;">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Identitas Ibu Hamil & Suami</h5>
                        <p class="form-section-desc">Nomor NIK, nama lengkap ibu, data suami, dan kontak WhatsApp.</p>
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
                                <input type="text" name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($bumil['nik']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-person-dress text-muted"></i> Nama Lengkap Ibu</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-nurse field-icon"></i>
                                <input type="text" name="nama_ibu" class="form-control" value="<?= htmlspecialchars($bumil['nama_ibu']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-person text-muted"></i> Nama Suami / Kepala Keluarga</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-tie field-icon"></i>
                                <input type="text" name="nama_suami" class="form-control" value="<?= htmlspecialchars($bumil['nama_suami'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-city text-muted"></i> Tempat Lahir</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon"></i>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($bumil['tempat_lahir'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Lahir</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($bumil['tanggal_lahir']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-droplet text-muted"></i> Golongan Darah</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet field-icon"></i>
                                <select name="golongan_darah" class="form-select">
                                    <option value="-" <?= ($bumil['golongan_darah'] === '-') ? 'selected' : '' ?>>- Tidak Tahu -</option>
                                    <option value="A" <?= ($bumil['golongan_darah'] === 'A') ? 'selected' : '' ?>>Golongan A</option>
                                    <option value="B" <?= ($bumil['golongan_darah'] === 'B') ? 'selected' : '' ?>>Golongan B</option>
                                    <option value="AB" <?= ($bumil['golongan_darah'] === 'AB') ? 'selected' : '' ?>>Golongan AB</option>
                                    <option value="O" <?= ($bumil['golongan_darah'] === 'O') ? 'selected' : '' ?>>Golongan O</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Badan Ibu</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_badan" class="form-control" value="<?= $bumil['tinggi_badan'] ?>">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-whatsapp text-success"></i> No. Telp / WhatsApp</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($bumil['no_telp']) ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Data Kehamilan & HPL -->
                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#e0f2fe;color:#0284c7;">
                        <i class="fa-solid fa-baby-carriage"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Data Kehamilan & Estimasi Kelahiran</h5>
                        <p class="form-section-desc">Usia kehamilan saat ini, perkiraan lahir (HPL), dan pembaruan status kehamilan.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-muted"></i> Usia Kehamilan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="usia_kehamilan" class="form-control" min="1" max="44" value="<?= $bumil['usia_kehamilan'] ?>" required>
                                <span class="input-group-text">Minggu</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Hari Perkiraan Lahir (HPL)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="hpl" class="form-control" value="<?= htmlspecialchars($bumil['hpl']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-triangle-exclamation text-muted"></i> Status Kehamilan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <select name="status_kehamilan" class="form-select fw-semibold" required>
                                    <option value="Normal" <?= ($bumil['status_kehamilan'] === 'Normal') ? 'selected' : '' ?>>Normal (Kondisi Sehat)</option>
                                    <option value="Risiko Tinggi (Resti)" <?= ($bumil['status_kehamilan'] === 'Risiko Tinggi (Resti)') ? 'selected' : '' ?>>Risiko Tinggi (Resti)</option>
                                    <option value="Kekurangan Energi Kronis (KEK)" <?= ($bumil['status_kehamilan'] === 'Kekurangan Energi Kronis (KEK)') ? 'selected' : '' ?>>Kekurangan Energi Kronis (KEK)</option>
                                    <option value="Melahirkan" <?= ($bumil['status_kehamilan'] === 'Melahirkan') ? 'selected' : '' ?>>Melahirkan</option>
                                    <option value="Selesai" <?= ($bumil['status_kehamilan'] === 'Selesai') ? 'selected' : '' ?>>Selesai Masa Nifas</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-house-door text-muted"></i> Alamat Lengkap Domisili</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($bumil['alamat']) ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Catatan Medis & Riwayat Penyakit</span>
                                <span class="badge-optional">Catatan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-journal-medical field-icon" style="top: 18px;"></i>
                                <textarea name="catatan_kesehatan" class="form-control" rows="2" placeholder="Catatan kondisi ibu..."><?= htmlspecialchars($bumil['catatan_kesehatan'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Data perubahan ibu hamil langsung diperbarui
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="btn btn-glass-dark px-4">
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
                        <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($bumil['alamat']) ?></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan Kesehatan / Riwayat Medis</label>
                        <textarea name="catatan_kesehatan" class="form-control" rows="2"><?= htmlspecialchars($bumil['catatan_kesehatan'] ?? '') ?></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
