<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kegiatan/tambah.php
 * Tambah Jadwal Kegiatan Posyandu
 */
$pageTitle = 'Tambah Jadwal Kegiatan';
$activeMenu = 'kegiatan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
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
        $error = 'Harap isi nama kegiatan, tanggal, lokasi, dan penanggung jawab.';
    } else {
        $sqlInsert = "INSERT INTO kegiatan_posyandu 
            (nama_kegiatan, tanggal_kegiatan, waktu_mulai, waktu_selesai, lokasi, nama_petugas, target_peserta, status_kegiatan, keterangan) 
            VALUES 
            (:nama, :tanggal, :mulai, :selesai, :lokasi, :petugas, :target, :status, :ket)";
        
        $stmt = $db->prepare($sqlInsert);
        $success = $stmt->execute([
            ':nama'    => $nama_kegiatan,
            ':tanggal' => $tanggal_kegiatan,
            ':mulai'   => $waktu_mulai,
            ':selesai' => $waktu_selesai,
            ':lokasi'  => $lokasi,
            ':petugas' => $nama_petugas,
            ':target'  => $target_peserta,
            ':status'  => $status_kegiatan,
            ':ket'     => $keterangan
        ]);

        if ($success) {
            set_flash('success', "Jadwal kegiatan <strong>{$nama_kegiatan}</strong> berhasil ditambahkan!");
            header('Location: ' . base_url('modules/kegiatan/index.php'));
            exit;
        } else {
            $error = 'Gagal menyimpan jadwal kegiatan.';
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
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Buat Jadwal Baru</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-regular fa-calendar-plus"></i>
                    </span>
                    Jadwalkan Kegiatan Posyandu
                </h3>
                <p class="text-muted mb-0">Rencanakan agenda kegiatan rutin, penimbangan, dan penyuluhan Posyandu Digital.</p>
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
                        <p class="form-section-desc">Nama acara, sasaran peserta, waktu pelaksanaan, dan lokasi.</p>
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
                                <input type="text" name="nama_kegiatan" class="form-control" placeholder="Contoh: Penimbangan Rutin Bulanan & Pemberian Vitamin A" required>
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
                                <input type="date" name="tanggal_kegiatan" class="form-control" value="<?= date('Y-m-d') ?>" required>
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
                                <input type="time" name="waktu_mulai" class="form-control" value="08:30" required>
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
                                <input type="time" name="waktu_selesai" class="form-control" value="11:30" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-geo-alt text-muted"></i> Lokasi Acara</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-building field-icon"></i>
                                <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Balai Desa Sanglar / Gedung Posyandu" required>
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
                                <input type="text" name="nama_petugas" class="form-control" placeholder="Nama bidan / kader" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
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
                                <input type="text" name="target_peserta" class="form-control" placeholder="Contoh: Balita usia 0-5 tahun & Ibu Hamil" value="Balita & Ibu Hamil">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-lightning-charge text-muted"></i> Status Jadwal</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-tag field-icon"></i>
                                <select name="status_kegiatan" class="form-select">
                                    <option value="Akan Datang">Akan Datang</option>
                                    <option value="Sedang Berjalan">Sedang Berjalan</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern mb-0">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Rincian Agenda & Catatan Tambahan</span>
                                <span class="badge-optional">Agenda</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-card-text field-icon" style="top: 18px;"></i>
                                <textarea name="keterangan" class="form-control" rows="3" placeholder="Rincian acara, perlengkapan yang perlu dibawa warga (buku KIA, fotokopi KK, dsb.)..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-globe text-primary me-1"></i> Jadwal otomatis tampil di portal publik warga
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/kegiatan/index.php') ?>" class="btn btn-glass-dark px-4">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                            <i class="bi bi-check2-circle fs-5"></i> Simpan Jadwal Kegiatan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
