<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/balita/edit.php
 * Ubah Data Balita
 */
$pageTitle = 'Edit Data Balita';
$activeMenu = 'balita';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM balita WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$balita = $stmt->fetch();

if (!$balita) {
    set_flash('danger', 'Data balita tidak ditemukan!');
    header('Location: ' . base_url('modules/balita/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik                 = clean($_POST['nik'] ?? '');
    $nama_balita         = clean($_POST['nama_balita'] ?? '');
    $jenis_kelamin       = clean($_POST['jenis_kelamin'] ?? 'L');
    $tempat_lahir        = clean($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir       = clean($_POST['tanggal_lahir'] ?? '');
    $nama_ayah           = clean($_POST['nama_ayah'] ?? '');
    $nama_ibu            = clean($_POST['nama_ibu'] ?? '');
    $alamat              = clean($_POST['alamat'] ?? '');
    $no_telp_ortu        = clean($_POST['no_telp_ortu'] ?? '');
    $bb_lahir            = (float)($_POST['bb_lahir'] ?? 3.0);
    $tb_lahir            = (float)($_POST['tb_lahir'] ?? 48.0);
    $lingkar_kepala_lahir= (float)($_POST['lingkar_kepala_lahir'] ?? 34.0);
    $anak_ke             = (int)($_POST['anak_ke'] ?? 1);
    $golongan_darah      = clean($_POST['golongan_darah'] ?? '-');
    $status_aktif        = (int)($_POST['status_aktif'] ?? 1);

    if (empty($nik) || empty($nama_balita) || empty($tanggal_lahir) || empty($nama_ibu) || empty($alamat)) {
        $error = 'Harap lengkapi semua bidang yang bertanda bintang (*).';
    } else {
        // Cek duplikasi NIK selain dirinya sendiri
        $stmtCheck = $db->prepare("SELECT id FROM balita WHERE nik = :nik AND id != :id LIMIT 1");
        $stmtCheck->execute([':nik' => $nik, ':id' => $id]);
        if ($stmtCheck->fetch()) {
            $error = "NIK <strong>{$nik}</strong> sudah digunakan oleh balita lain!";
        } else {
            $sqlUpdate = "UPDATE balita SET 
                nik = :nik,
                nama_balita = :nama_balita,
                jenis_kelamin = :jenis_kelamin,
                tempat_lahir = :tempat_lahir,
                tanggal_lahir = :tanggal_lahir,
                nama_ayah = :nama_ayah,
                nama_ibu = :nama_ibu,
                alamat = :alamat,
                no_telp_ortu = :no_telp_ortu,
                bb_lahir = :bb_lahir,
                tb_lahir = :tb_lahir,
                lingkar_kepala_lahir = :lingkar_kepala_lahir,
                anak_ke = :anak_ke,
                golongan_darah = :golongan_darah,
                status_aktif = :status_aktif
                WHERE id = :id";
            
            $stmtUpdate = $db->prepare($sqlUpdate);
            $success = $stmtUpdate->execute([
                ':nik'                  => $nik,
                ':nama_balita'          => $nama_balita,
                ':jenis_kelamin'        => $jenis_kelamin,
                ':tempat_lahir'         => $tempat_lahir,
                ':tanggal_lahir'        => $tanggal_lahir,
                ':nama_ayah'            => $nama_ayah,
                ':nama_ibu'             => $nama_ibu,
                ':alamat'               => $alamat,
                ':no_telp_ortu'         => $no_telp_ortu,
                ':bb_lahir'             => $bb_lahir,
                ':tb_lahir'             => $tb_lahir,
                ':lingkar_kepala_lahir' => $lingkar_kepala_lahir,
                ':anak_ke'              => $anak_ke,
                ':golongan_darah'       => $golongan_darah,
                ':status_aktif'         => $status_aktif,
                ':id'                   => $id
            ]);

            if ($success) {
                set_flash('success', "Data balita <strong>{$nama_balita}</strong> berhasil diperbarui!");
                header('Location: ' . base_url('modules/balita/index.php'));
                exit;
            } else {
                $error = 'Gagal memperbarui data balita.';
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/balita/index.php') ?>" class="text-muted text-decoration-none">Data Balita</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Edit Data</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-user-pen"></i>
                    </span>
                    Edit Data Balita
                </h3>
                <p class="text-muted mb-0">Perbarui biodata dan data kelahiran balita: <strong class="text-dark"><?= htmlspecialchars($balita['nama_balita']) ?></strong></p>
            </div>
            <a href="<?= base_url('modules/balita/index.php') ?>" class="btn btn-glass-dark">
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

                <!-- Section 1: Identitas Balita -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Identitas Balita</h5>
                        <p class="form-section-desc">Nomor NIK, nama balita, jenis kelamin, dan data lahir.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-address-card text-muted"></i> NIK Balita</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-badge field-icon"></i>
                                <input type="text" name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($balita['nik']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-signature text-muted"></i> Nama Balita</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-child-reaching field-icon"></i>
                                <input type="text" name="nama_balita" class="form-control" value="<?= htmlspecialchars($balita['nama_balita']) ?>" required>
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
                                    <option value="L" <?= ($balita['jenis_kelamin'] === 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
                                    <option value="P" <?= ($balita['jenis_kelamin'] === 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-city text-muted"></i> Tempat Lahir</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt field-icon"></i>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($balita['tempat_lahir']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Lahir</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($balita['tanggal_lahir']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-list-ol text-muted"></i> Anak Ke-</span>
                                <span class="badge-optional">Urutan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-sort-numeric-up field-icon"></i>
                                <input type="number" name="anak_ke" class="form-control" value="<?= (int)$balita['anak_ke'] ?>" min="1">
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
                                    <option value="-" <?= ($balita['golongan_darah'] === '-') ? 'selected' : '' ?>>- Tidak Tahu -</option>
                                    <option value="A" <?= ($balita['golongan_darah'] === 'A') ? 'selected' : '' ?>>Golongan A</option>
                                    <option value="B" <?= ($balita['golongan_darah'] === 'B') ? 'selected' : '' ?>>Golongan B</option>
                                    <option value="AB" <?= ($balita['golongan_darah'] === 'AB') ? 'selected' : '' ?>>Golongan AB</option>
                                    <option value="O" <?= ($balita['golongan_darah'] === 'O') ? 'selected' : '' ?>>Golongan O</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-activity text-muted"></i> Status Keaktifan</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-check-circle field-icon"></i>
                                <select name="status_aktif" class="form-select">
                                    <option value="1" <?= ($balita['status_aktif'] == 1) ? 'selected' : '' ?>>Aktif di Posyandu</option>
                                    <option value="0" <?= ($balita['status_aktif'] == 0) ? 'selected' : '' ?>>Nonaktif / Pindah Domisili</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Antropometri Kelahiran -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-weight-scale"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Ukuran Fisik Saat Lahir</h5>
                        <p class="form-section-desc">Berat badan, panjang badan, dan lingkar kepala saat baru lahir.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-weight-scale text-muted"></i> Berat Badan Lahir (kg)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="bb_lahir" class="form-control" value="<?= $balita['bb_lahir'] ?>" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Badan Lahir (cm)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tb_lahir" class="form-control" value="<?= $balita['tb_lahir'] ?>" required>
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-circle-notch text-muted"></i> Lingkar Kepala Lahir (cm)</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="lingkar_kepala_lahir" class="form-control" value="<?= $balita['lingkar_kepala_lahir'] ?>">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Data Orang Tua & Domisili -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-house-chimney-user"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Data Orang Tua & Domisili</h5>
                        <p class="form-section-desc">Nama orang tua kandung, nomor WhatsApp, dan alamat domisili terkini.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-person-breastfeeding text-muted"></i> Nama Ibu Kandung</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-nurse field-icon"></i>
                                <input type="text" name="nama_ibu" class="form-control" value="<?= htmlspecialchars($balita['nama_ibu']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-person text-muted"></i> Nama Ayah</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-tie field-icon"></i>
                                <input type="text" name="nama_ayah" class="form-control" value="<?= htmlspecialchars($balita['nama_ayah'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-whatsapp text-success"></i> No. Telp / WhatsApp Orang Tua</span>
                                <span class="badge-optional">Kontak</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_telp_ortu" class="form-control" value="<?= htmlspecialchars($balita['no_telp_ortu'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-geo-alt text-muted"></i> Alamat Lengkap Domisili</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-house-door field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($balita['alamat']) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Data perubahan balita otomatis tersimpan
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/balita/index.php') ?>" class="btn btn-glass-dark px-4">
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

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
