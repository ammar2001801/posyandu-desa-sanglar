<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/pengaturan/index.php
 * Pengaturan Profil Posyandu, Kop Surat Resmi & Backup Database (Khusus Admin)
 */
$pageTitle  = 'Pengaturan Posyandu';
$activeMenu = 'pengaturan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

require_admin();

$db = get_db();
ensure_settings_table($db);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_save_settings'])) {
    verify_csrf();

    $payload = [
        'nama_posyandu' => clean($_POST['nama_posyandu'] ?? ''),
        'nama_desa'     => clean($_POST['nama_desa'] ?? ''),
        'kecamatan'     => clean($_POST['kecamatan'] ?? ''),
        'kabupaten'     => clean($_POST['kabupaten'] ?? ''),
        'alamat'        => clean($_POST['alamat'] ?? ''),
        'no_wa'         => clean($_POST['no_wa'] ?? ''),
        'jadwal_rutin'  => clean($_POST['jadwal_rutin'] ?? ''),
        'nama_ketua'    => clean($_POST['nama_ketua'] ?? ''),
        'nip_ketua'     => clean($_POST['nip_ketua'] ?? ''),
        'nama_bidan'    => clean($_POST['nama_bidan'] ?? ''),
    ];

    if (empty($payload['nama_posyandu']) || empty($payload['nama_desa'])) {
        $error = 'Nama Posyandu dan Nama Desa wajib diisi.';
    } else {
        save_settings($db, $payload);
        set_flash('success', 'Pengaturan profil Posyandu & kop surat resmi berhasil diperbarui!');
        header('Location: ' . base_url('modules/pengaturan/index.php'));
        exit;
    }
}

$cfg = get_all_settings(true);
$dbDriver = strtoupper($db->getAttribute(PDO::ATTR_DRIVER_NAME));
?>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <!-- Page Header -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-success p-2" style="width:42px;height:42px;background:#ecfdf5;">
                        <i class="bi bi-sliders"></i>
                    </span>
                    Pengaturan Profil Posyandu
                </h3>
                <p class="text-muted mb-0">Atur identitas resmi Posyandu, kop surat laporan PDF/Excel, kontak WhatsApp, serta backup database.</p>
            </div>
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                <i class="bi bi-database-check me-1"></i> Engine Aktif: <?= htmlspecialchars($dbDriver) ?>
            </span>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger d-flex align-items-center rounded-4 shadow-sm mb-4 border-0 p-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                <div><?= $error ?></div>
            </div>
        <?php endif; ?>

        <!-- Form Pengaturan Profil & Kop Surat -->
        <div class="card-form-wrapper mb-4">
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="action_save_settings" value="1">

                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Identitas Posyandu & Wilayah Desa</h5>
                        <p class="form-section-desc">Ditampilkan otomatis pada Portal Publik, Dashboard, dan Kop Surat Laporan.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-hospital text-muted"></i> Nama Posyandu</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <input type="text" name="nama_posyandu" class="form-control" value="<?= htmlspecialchars($cfg['nama_posyandu'] ?? 'Posyandu Desa Sanglar') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-geo-alt text-muted"></i> Nama Desa / Kelurahan</span>
                                <span class="badge-required">Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-signpost-2 field-icon"></i>
                                <input type="text" name="nama_desa" class="form-control" value="<?= htmlspecialchars($cfg['nama_desa'] ?? 'Desa Sanglar') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-map text-muted"></i> Kecamatan</span>
                                <span class="badge-optional">Kop Surat</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-pin-map field-icon"></i>
                                <input type="text" name="kecamatan" class="form-control" value="<?= htmlspecialchars($cfg['kecamatan'] ?? '') ?>" placeholder="Contoh: Kecamatan Reteh">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-building text-muted"></i> Kabupaten / Kota</span>
                                <span class="badge-optional">Kop Surat</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-buildings field-icon"></i>
                                <input type="text" name="kabupaten" class="form-control" value="<?= htmlspecialchars($cfg['kabupaten'] ?? '') ?>" placeholder="Contoh: Kabupaten Indragiri Hilir">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-whatsapp text-success"></i> Nomor WhatsApp Bidan / Posyandu</span>
                                <span class="badge-optional">Kontak</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-telephone field-icon"></i>
                                <input type="text" name="no_wa" class="form-control" value="<?= htmlspecialchars($cfg['no_wa'] ?? '') ?>" placeholder="0812-xxxx-xxxx">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-clock text-muted"></i> Jadwal Pelayanan Rutin</span>
                                <span class="badge-optional">Portal</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-week field-icon"></i>
                                <input type="text" name="jadwal_rutin" class="form-control" value="<?= htmlspecialchars($cfg['jadwal_rutin'] ?? '') ?>" placeholder="Setiap Hari Rabu Minggu ke-2 & ke-3">
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="bi bi-house-door text-muted"></i> Alamat Lengkap Balai Posyandu</span>
                                <span class="badge-optional">Alamat</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt-fill field-icon" style="top: 18px;"></i>
                                <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($cfg['alamat'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section-header">
                    <div class="form-section-icon" style="background:#e0f2fe;color:#0284c7;">
                        <i class="bi bi-pen"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Penandatangan Laporan Resmi (PDF)</h5>
                        <p class="form-section-desc">Nama Ketua Posyandu dan Bidan Desa yang tercantum di bawah lembar laporan.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern mb-0">
                            <label class="form-label"><span class="form-label-title">Nama Ketua Posyandu</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-person-badge field-icon"></i>
                                <input type="text" name="nama_ketua" class="form-control" value="<?= htmlspecialchars($cfg['nama_ketua'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern mb-0">
                            <label class="form-label"><span class="form-label-title">NIP / NIK Ketua</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-credit-card-2-front field-icon"></i>
                                <input type="text" name="nip_ketua" class="form-control" value="<?= htmlspecialchars($cfg['nip_ketua'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern mb-0">
                            <label class="form-label"><span class="form-label-title">Nama Bidan Desa</span></label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-nurse field-icon"></i>
                                <input type="text" name="nama_bidan" class="form-control" value="<?= htmlspecialchars($cfg['nama_bidan'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top">
                    <div class="text-muted small">
                        <i class="bi bi-check-circle-fill text-success me-1"></i> Perubahan langsung berlaku di seluruh halaman & cetakan PDF
                    </div>
                    <button type="submit" class="btn btn-gradient-success btn-shine px-4 py-2">
                        <i class="bi bi-check2-circle fs-5"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        <!-- Kartu Backup Database 1-Klik -->
        <div class="card-modern p-4 border-start border-4 border-primary">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="form-section-icon" style="background:#e0f2fe;color:#0284c7;width:48px;height:48px;font-size:1.35rem;">
                        <i class="bi bi-cloud-download"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">Backup Database Posyandu (1-Klik)</h5>
                        <p class="text-muted small mb-0">Unduh salinan lengkap seluruh data balita, ibu hamil, pemeriksaan, imunisasi, kegiatan, kader, dan pengaturan dalam format <code>.sql</code> untuk arsip keamanan rutin.</p>
                    </div>
                </div>
                <form method="POST" action="<?= base_url('modules/pengaturan/backup.php') ?>" class="flex-shrink-0">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-gradient-primary btn-shine px-4 py-2">
                        <i class="bi bi-download me-1"></i> Unduh Backup SQL
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
