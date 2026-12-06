<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/lansia/edit.php
 * Edit Data Peserta Posyandu Lansia
 */
$pageTitle  = 'Edit Data Lansia';
$activeMenu = 'lansia';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
ensure_lansia_tables($db);

$id = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM lansia WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$lansia = $stmt->fetch();

if (!$lansia) {
    set_flash('danger', 'Data lansia tidak ditemukan!');
    header('Location: ' . base_url('modules/lansia/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nik              = clean($_POST['nik'] ?? '');
    $nama_lansia      = clean($_POST['nama_lansia'] ?? '');
    $jenis_kelamin    = clean($_POST['jenis_kelamin'] ?? 'P');
    $tempat_lahir     = clean($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir    = clean($_POST['tanggal_lahir'] ?? '');
    $nama_keluarga    = clean($_POST['nama_keluarga'] ?? '');
    $no_telp          = clean($_POST['no_telp'] ?? '');
    $golongan_darah   = clean($_POST['golongan_darah'] ?? '-');
    $riwayat_penyakit = clean($_POST['riwayat_penyakit'] ?? 'Tidak Ada');
    $alamat           = clean($_POST['alamat'] ?? '');
    $status_aktif     = (int)($_POST['status_aktif'] ?? 1);

    if (empty($nik) || empty($nama_lansia) || empty($tanggal_lahir) || empty($alamat)) {
        $error = 'NIK, Nama Lansia, Tanggal Lahir, dan Alamat wajib diisi.';
    } else {
        $stmtCheck = $db->prepare("SELECT id FROM lansia WHERE nik = :nik AND id != :id LIMIT 1");
        $stmtCheck->execute([':nik' => $nik, ':id' => $id]);
        if ($stmtCheck->fetch()) {
            $error = 'NIK tersebut sudah digunakan peserta lansia lain.';
        } else {
            $stmtUpd = $db->prepare("UPDATE lansia SET
                nik = :nik, nama_lansia = :nama, jenis_kelamin = :jk, tempat_lahir = :tmp,
                tanggal_lahir = :tgl, alamat = :alamat, no_telp = :telp, nama_keluarga = :kel,
                golongan_darah = :gol, riwayat_penyakit = :riwayat, status_aktif = :aktif
                WHERE id = :id");
            $ok = $stmtUpd->execute([
                ':nik'     => $nik,
                ':nama'    => $nama_lansia,
                ':jk'      => $jenis_kelamin,
                ':tmp'     => $tempat_lahir,
                ':tgl'     => $tanggal_lahir,
                ':alamat'  => $alamat,
                ':telp'    => $no_telp,
                ':kel'     => $nama_keluarga,
                ':gol'     => $golongan_darah,
                ':riwayat' => $riwayat_penyakit,
                ':aktif'   => $status_aktif,
                ':id'      => $id,
            ]);

            if ($ok) {
                set_flash('success', "Data lansia <strong>{$nama_lansia}</strong> berhasil diperbarui!");
                header('Location: ' . base_url('modules/lansia/index.php'));
                exit;
            } else {
                $error = 'Gagal memperbarui data lansia.';
            }
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Edit Data Lansia</h3>
                <p class="text-muted mb-0">Perbarui biodata, riwayat penyakit, dan kontak keluarga: <strong class="text-dark"><?= htmlspecialchars($lansia['nama_lansia']) ?></strong></p>
            </div>
            <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass-dark">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-4 shadow-sm mb-4 border-0 p-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div><?= htmlspecialchars($error) ?></div>
            </div>
        <?php endif; ?>

        <div class="card-form-wrapper">
            <form method="POST" action="">
                <?= csrf_field() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">NIK Lansia</span><span class="badge-required">Wajib</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-credit-card-2-front field-icon"></i>
                                <input type="text" name="nik" class="form-control" maxlength="16" value="<?= htmlspecialchars($lansia['nik']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Nama Lengkap Lansia</span><span class="badge-required">Wajib</span></label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-person-cane field-icon"></i>
                                <input type="text" name="nama_lansia" class="form-control" value="<?= htmlspecialchars($lansia['nama_lansia']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Jenis Kelamin</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-gender-ambiguous field-icon"></i>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="P" <?= ($lansia['jenis_kelamin'] === 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                                    <option value="L" <?= ($lansia['jenis_kelamin'] === 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Tempat Lahir</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-building field-icon"></i>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($lansia['tempat_lahir'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Tanggal Lahir</span><span class="badge-required">Wajib</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-date field-icon"></i>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($lansia['tanggal_lahir']) ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Golongan Darah</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet field-icon"></i>
                                <select name="golongan_darah" class="form-select">
                                    <?php foreach (['-', 'A', 'B', 'AB', 'O'] as $gd): ?>
                                        <option value="<?= $gd ?>" <?= ($lansia['golongan_darah'] === $gd) ? 'selected' : '' ?>><?= ($gd === '-') ? '- Tidak Tahu -' : 'Golongan ' . $gd ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Riwayat Penyakit</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-clipboard2-pulse field-icon"></i>
                                <input type="text" name="riwayat_penyakit" class="form-control" value="<?= htmlspecialchars($lansia['riwayat_penyakit'] ?? 'Tidak Ada') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Status Keaktifan</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-check-circle field-icon"></i>
                                <select name="status_aktif" class="form-select">
                                    <option value="1" <?= ($lansia['status_aktif'] == 1) ? 'selected' : '' ?>>Aktif</option>
                                    <option value="0" <?= ($lansia['status_aktif'] == 0) ? 'selected' : '' ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">Nama Keluarga / Pendamping</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-hearts field-icon"></i>
                                <input type="text" name="nama_keluarga" class="form-control" value="<?= htmlspecialchars($lansia['nama_keluarga'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label"><span class="form-label-title">No. Telp / WhatsApp</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($lansia['no_telp'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label"><span class="form-label-title">Alamat Domisili</span><span class="badge-required">Wajib</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-house-door field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($lansia['alamat']) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-4 border-top">
                    <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass-dark px-4">Batal</a>
                    <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                        <i class="bi bi-check2-circle"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
