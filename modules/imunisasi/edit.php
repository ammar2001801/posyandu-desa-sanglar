<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/imunisasi/edit.php
 * Ubah Data Imunisasi Balita
 */
$pageTitle = 'Edit Data Imunisasi';
$activeMenu = 'imunisasi';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("
    SELECT i.*, b.nama_balita, b.nik as nik_balita 
    FROM imunisasi i 
    JOIN balita b ON i.balita_id = b.id 
    WHERE i.id = :id LIMIT 1
");
$stmt->execute([':id' => $id]);
$imun = $stmt->fetch();

if (!$imun) {
    set_flash('danger', 'Data imunisasi tidak ditemukan!');
    header('Location: ' . base_url('modules/imunisasi/index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $jenis_imunisasi    = clean($_POST['jenis_imunisasi'] ?? '');
    $tanggal_pemberian  = clean($_POST['tanggal_pemberian'] ?? date('Y-m-d'));
    $dosis              = clean($_POST['dosis'] ?? '0.5 ml');
    $nama_petugas       = clean($_POST['nama_petugas'] ?? '');
    $jadwal_berikutnya  = !empty($_POST['jadwal_berikutnya']) ? clean($_POST['jadwal_berikutnya']) : null;
    $status_imunisasi   = clean($_POST['status_imunisasi'] ?? 'Selesai');
    $keterangan         = clean($_POST['keterangan'] ?? '');

    if (empty($jenis_imunisasi) || empty($tanggal_pemberian) || empty($nama_petugas)) {
        $error = 'Harap lengkapi semua kolom yang wajib.';
    } else {
        $sqlUpdate = "UPDATE imunisasi SET 
            jenis_imunisasi = :jenis_imunisasi,
            tanggal_pemberian = :tanggal_pemberian,
            dosis = :dosis,
            nama_petugas = :nama_petugas,
            jadwal_berikutnya = :jadwal_berikutnya,
            status_imunisasi = :status_imunisasi,
            keterangan = :keterangan
            WHERE id = :id";
        
        $stmtUpdate = $db->prepare($sqlUpdate);
        $success = $stmtUpdate->execute([
            ':jenis_imunisasi'   => $jenis_imunisasi,
            ':tanggal_pemberian' => $tanggal_pemberian,
            ':dosis'             => $dosis,
            ':nama_petugas'      => $nama_petugas,
            ':jadwal_berikutnya' => $jadwal_berikutnya,
            ':status_imunisasi'  => $status_imunisasi,
            ':keterangan'        => $keterangan,
            ':id'                => $id
        ]);

        if ($success) {
            set_flash('success', 'Catatan imunisasi berhasil diperbarui!');
            header('Location: ' . base_url('modules/balita/detail.php?id=' . $imun['balita_id']));
            exit;
        } else {
            $error = 'Gagal memperbarui catatan imunisasi.';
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/imunisasi/index.php') ?>" class="text-muted text-decoration-none">Data Imunisasi</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Edit Imunisasi</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </span>
                    Edit Catatan Imunisasi Balita
                </h3>
                <p class="text-muted mb-0">Balita: <strong class="text-dark"><?= htmlspecialchars($imun['nama_balita']) ?></strong> (NIK: <?= htmlspecialchars($imun['nik_balita']) ?>)</p>
            </div>
            <a href="<?= base_url('modules/imunisasi/index.php') ?>" class="btn btn-glass-dark">
                <i class="bi bi-arrow-left"></i> Kembali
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
                        <i class="fa-solid fa-syringe"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Data Vaksinasi & Pelaksanaan</h5>
                        <p class="form-section-desc">Sesuaikan jenis vaksin, tanggal injeksi/tetes, dan dosis.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-syringe text-muted"></i> Jenis Imunisasi / Vaksin</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-vial-virus field-icon"></i>
                                <input type="text" name="jenis_imunisasi" class="form-control" value="<?= htmlspecialchars($imun['jenis_imunisasi']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Pemberian</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-event field-icon"></i>
                                <input type="date" name="tanggal_pemberian" class="form-control" value="<?= $imun['tanggal_pemberian'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-flask-vial text-muted"></i> Dosis Vaksin</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet-half field-icon"></i>
                                <input type="text" name="dosis" class="form-control" value="<?= htmlspecialchars($imun['dosis']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clipboard-check text-muted"></i> Status Imunisasi</span>
                                <span class="badge-optional">Status</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-check2-circle field-icon"></i>
                                <select name="status_imunisasi" class="form-select">
                                    <option value="Selesai" <?= ($imun['status_imunisasi'] === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Terjadwal" <?= ($imun['status_imunisasi'] === 'Terjadwal') ? 'selected' : '' ?>>Terjadwal</option>
                                    <option value="Tertunda" <?= ($imun['status_imunisasi'] === 'Tertunda') ? 'selected' : '' ?>>Tertunda</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-nurse text-muted"></i> Nama Petugas / Bidan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-doctor field-icon"></i>
                                <input type="text" name="nama_petugas" class="form-control" value="<?= htmlspecialchars($imun['nama_petugas']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-plus text-muted"></i> Jadwal Imunisasi Berikutnya</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-plus field-icon"></i>
                                <input type="date" name="jadwal_berikutnya" class="form-control" value="<?= $imun['jadwal_berikutnya'] ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Keterangan / Reaksi (KIPI)</span>
                                <span class="badge-optional">Catatan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-chat-square-text field-icon"></i>
                                <input type="text" name="keterangan" class="form-control" value="<?= htmlspecialchars($imun['keterangan'] ?? '') ?>" placeholder="Catatan efek samping...">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Data perubahan langsung diperbarui di database
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/imunisasi/index.php') ?>" class="btn btn-glass-dark px-4">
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
