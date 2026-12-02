<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kegiatan/edit.php
 * Ubah Jadwal Kegiatan Posyandu
 */
$pageTitle = 'Edit Jadwal Kegiatan';
$activeMenu = 'kegiatan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM kegiatan_posyandu WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$kegiatan = $stmt->fetch();

if (!$kegiatan) {
    set_flash('danger', 'Jadwal kegiatan tidak ditemukan!');
    header('Location: ' . base_url('modules/kegiatan/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $nama_kegiatan    = clean($_POST['nama_kegiatan'] ?? '');
    $tanggal_kegiatan = clean($_POST['tanggal_kegiatan'] ?? date('Y-m-d'));
    $waktu_mulai      = clean($_POST['waktu_mulai'] ?? '08:00');
    $waktu_selesai    = clean($_POST['waktu_selesai'] ?? '11:00');
    $lokasi           = clean($_POST['lokasi'] ?? '');
    $nama_petugas     = clean($_POST['nama_petugas'] ?? '');
    $target_peserta   = clean($_POST['target_peserta'] ?? 'Balita & Ibu Hamil');
    $status_kegiatan  = clean($_POST['status_kegiatan'] ?? 'Akan Datang');
    $keterangan       = clean($_POST['keterangan'] ?? '');

    if (empty($nama_kegiatan) || empty($tanggal_kegiatan) || empty($lokasi) || empty($nama_petugas)) {
        $error = 'Harap lengkapi semua kolom yang wajib diisi.';
    } else {
        $sqlUpdate = "UPDATE kegiatan_posyandu SET 
            nama_kegiatan = :nama,
            tanggal_kegiatan = :tanggal,
            waktu_mulai = :mulai,
            waktu_selesai = :selesai,
            lokasi = :lokasi,
            nama_petugas = :petugas,
            target_peserta = :target,
            status_kegiatan = :status,
            keterangan = :ket
            WHERE id = :id";
        
        $stmtUpdate = $db->prepare($sqlUpdate);
        $success = $stmtUpdate->execute([
            ':nama'    => $nama_kegiatan,
            ':tanggal' => $tanggal_kegiatan,
            ':mulai'   => $waktu_mulai,
            ':selesai' => $waktu_selesai,
            ':lokasi'  => $lokasi,
            ':petugas' => $nama_petugas,
            ':target'  => $target_peserta,
            ':status'  => $status_kegiatan,
            ':ket'     => $keterangan,
            ':id'      => $id
        ]);

        if ($success) {
            set_flash('success', "Kegiatan <strong>{$nama_kegiatan}</strong> berhasil diperbarui!");
            header('Location: ' . base_url('modules/kegiatan/index.php'));
            exit;
        } else {
            $error = 'Gagal memperbarui kegiatan posyandu.';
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/kegiatan/index.php') ?>" class="text-muted text-decoration-none">Jadwal Kegiatan</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Edit Kegiatan</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-regular fa-calendar-check"></i>
                    </span>
                    Edit Jadwal Kegiatan Posyandu
                </h3>
                <p class="text-muted mb-0">Perbarui rincian agenda, waktu, dan penanggung jawab kegiatan: <strong class="text-dark"><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></strong></p>
            </div>
            <a href="<?= base_url('modules/kegiatan/index.php') ?>" class="btn btn-glass-dark">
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

                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Informasi Agenda Kegiatan</h5>
                        <p class="form-section-desc">Nama acara, target sasaran, tanggal pelaksanaan, dan lokasi.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-heading text-muted"></i> Nama Kegiatan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-bookmark-star field-icon"></i>
                                <input type="text" name="nama_kegiatan" class="form-control" value="<?= htmlspecialchars($kegiatan['nama_kegiatan']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Pelaksanaan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="tanggal_kegiatan" class="form-control" value="<?= $kegiatan['tanggal_kegiatan'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-clock text-muted"></i> Waktu Mulai</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-clock field-icon"></i>
                                <input type="time" name="waktu_mulai" class="form-control" value="<?= substr($kegiatan['waktu_mulai'], 0, 5) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-clock text-muted"></i> Waktu Selesai</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-clock-history field-icon"></i>
                                <input type="time" name="waktu_selesai" class="form-control" value="<?= substr($kegiatan['waktu_selesai'], 0, 5) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-geo-alt text-muted"></i> Lokasi Kegiatan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-building field-icon"></i>
                                <input type="text" name="lokasi" class="form-control" value="<?= htmlspecialchars($kegiatan['lokasi']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-nurse text-muted"></i> Kader / Petugas PJ</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-check field-icon"></i>
                                <input type="text" name="nama_petugas" class="form-control" value="<?= htmlspecialchars($kegiatan['nama_petugas']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-users text-muted"></i> Target Peserta</span>
                                <span class="badge-optional">Sasaran</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-people field-icon"></i>
                                <input type="text" name="target_peserta" class="form-control" value="<?= htmlspecialchars($kegiatan['target_peserta']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-lightning-charge text-muted"></i> Status Kegiatan</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-tag field-icon"></i>
                                <select name="status_kegiatan" class="form-select">
                                    <option value="Akan Datang" <?= ($kegiatan['status_kegiatan'] === 'Akan Datang') ? 'selected' : '' ?>>Akan Datang</option>
                                    <option value="Sedang Berjalan" <?= ($kegiatan['status_kegiatan'] === 'Sedang Berjalan') ? 'selected' : '' ?>>Sedang Berjalan</option>
                                    <option value="Selesai" <?= ($kegiatan['status_kegiatan'] === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Keterangan & Rincian Acara</span>
                                <span class="badge-optional">Agenda</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-card-text field-icon" style="top: 18px;"></i>
                                <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($kegiatan['keterangan'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Perubahan jadwal kegiatan langsung tersinkronkan
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/kegiatan/index.php') ?>" class="btn btn-glass-dark px-4">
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
