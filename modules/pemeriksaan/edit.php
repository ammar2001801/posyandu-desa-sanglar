<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/pemeriksaan/edit.php
 * Ubah Catatan Pemeriksaan Balita
 */
$pageTitle = 'Edit Pemeriksaan Balita';
$activeMenu = 'pemeriksaan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

// Ambil data pemeriksaan
$stmt = $db->prepare("
    SELECT pb.*, b.nama_balita, b.nik as nik_balita, b.jenis_kelamin 
    FROM pemeriksaan_balita pb 
    JOIN balita b ON pb.balita_id = b.id 
    WHERE pb.id = :id LIMIT 1
");
$stmt->execute([':id' => $id]);
$periksa = $stmt->fetch();

if (!$periksa) {
    set_flash('danger', 'Data pemeriksaan tidak ditemukan!');
    header('Location: ' . base_url('modules/pemeriksaan/index.php'));
    exit;
}

$kaderList = $db->query("SELECT id, nama_kader, jabatan FROM kader WHERE status_aktif = 1 ORDER BY nama_kader ASC")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $kader_id            = !empty($_POST['kader_id']) ? (int)$_POST['kader_id'] : null;
    $tanggal_pemeriksaan = clean($_POST['tanggal_pemeriksaan'] ?? date('Y-m-d'));
    $usia_bulan          = (int)($_POST['usia_bulan'] ?? 0);
    $berat_badan         = (float)($_POST['berat_badan'] ?? 0);
    $tinggi_badan        = (float)($_POST['tinggi_badan'] ?? 0);
    $lingkar_kepala      = !empty($_POST['lingkar_kepala']) ? (float)$_POST['lingkar_kepala'] : null;
    $lingkar_lengan      = !empty($_POST['lingkar_lengan']) ? (float)$_POST['lingkar_lengan'] : null;
    $status_gizi         = clean($_POST['status_gizi'] ?? 'Gizi Baik (Normal)');
    $asi_eksklusif       = clean($_POST['asi_eksklusif'] ?? 'Ya');
    $vitamin_a           = clean($_POST['vitamin_a'] ?? 'Tidak');
    $obat_cacing         = clean($_POST['obat_cacing'] ?? 'Tidak');
    $keluhan             = clean($_POST['keluhan'] ?? '-');
    $catatan             = clean($_POST['catatan'] ?? '');

    if (empty($tanggal_pemeriksaan) || $berat_badan <= 0 || $tinggi_badan <= 0) {
        $error = 'Tanggal periksa, berat badan, dan tinggi badan wajib diisi dengan benar.';
    } else {
        $sqlUpdate = "UPDATE pemeriksaan_balita SET 
            kader_id = :kader_id,
            tanggal_pemeriksaan = :tanggal_pemeriksaan,
            usia_bulan = :usia_bulan,
            berat_badan = :berat_badan,
            tinggi_badan = :tinggi_badan,
            lingkar_kepala = :lingkar_kepala,
            lingkar_lengan = :lingkar_lengan,
            status_gizi = :status_gizi,
            asi_eksklusif = :asi_eksklusif,
            vitamin_a = :vitamin_a,
            obat_cacing = :obat_cacing,
            keluhan = :keluhan,
            catatan = :catatan
            WHERE id = :id";
        
        $stmtUpdate = $db->prepare($sqlUpdate);
        $success = $stmtUpdate->execute([
            ':kader_id'            => $kader_id,
            ':tanggal_pemeriksaan' => $tanggal_pemeriksaan,
            ':usia_bulan'          => $usia_bulan,
            ':berat_badan'         => $berat_badan,
            ':tinggi_badan'        => $tinggi_badan,
            ':lingkar_kepala'      => $lingkar_kepala,
            ':lingkar_lengan'      => $lingkar_lengan,
            ':status_gizi'         => $status_gizi,
            ':asi_eksklusif'       => $asi_eksklusif,
            ':vitamin_a'           => $vitamin_a,
            ':obat_cacing'         => $obat_cacing,
            ':keluhan'             => $keluhan,
            ':catatan'             => $catatan,
            ':id'                  => $id
        ]);

        if ($success) {
            set_flash('success', 'Catatan pemeriksaan balita berhasil diperbarui!');
            header('Location: ' . base_url('modules/balita/detail.php?id=' . $periksa['balita_id']));
            exit;
        } else {
            $error = 'Gagal memperbarui catatan pemeriksaan.';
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
                        <li class="breadcrumb-item"><a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="text-muted text-decoration-none">Pemeriksaan Balita</a></li>
                        <li class="breadcrumb-item active text-success fw-semibold" aria-current="page">Edit Pemeriksaan</li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-emerald-subtle text-success p-2" style="width:42px;height:42px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </span>
                    Edit Catatan Pemeriksaan Balita
                </h3>
                <p class="text-muted mb-0">Pasien: <strong class="text-dark"><?= htmlspecialchars($periksa['nama_balita']) ?></strong> (NIK: <?= htmlspecialchars($periksa['nik_balita']) ?>)</p>
            </div>
            <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-glass-dark">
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
                <input type="hidden" id="jenis_kelamin" value="<?= $periksa['jenis_kelamin'] ?>">

                <!-- Section 1: Tanggal & Usia -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-regular fa-calendar-check"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Waktu & Periode Usia Balita</h5>
                        <p class="form-section-desc">Tanggal penimbangan dan usia balita pada saat pemeriksaan.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-calendar-check text-muted"></i> Tanggal Pemeriksaan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-date field-icon"></i>
                                <input type="date" name="tanggal_pemeriksaan" id="tanggal_pemeriksaan" class="form-control" value="<?= $periksa['tanggal_pemeriksaan'] ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-clock-rotate-left text-muted"></i> Usia Balita (Bulan)</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="usia_bulan" id="usia_bulan" class="form-control" value="<?= $periksa['usia_bulan'] ?>" min="0" max="60" required>
                                <span class="input-group-text">Bulan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Antropometri -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-weight-scale"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Pengukuran Antropometri Fisik</h5>
                        <p class="form-section-desc">Hasil penimbangan berat badan, tinggi, lingkar kepala, dan LiLA.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-weight-scale text-muted"></i> Berat Badan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="berat_badan" id="berat_badan" class="form-control" value="<?= $periksa['berat_badan'] ?>" required>
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-arrows-up-down text-muted"></i> Tinggi Badan</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_badan" id="tinggi_badan" class="form-control" value="<?= $periksa['tinggi_badan'] ?>" required>
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-circle-notch text-muted"></i> Lingkar Kepala</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="lingkar_kepala" id="lingkar_kepala" class="form-control" value="<?= $periksa['lingkar_kepala'] ?>">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-sm-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-hand-holding-heart text-muted"></i> Lingkar Lengan LiLA</span>
                                <span class="badge-optional">Opsional</span>
                            </label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="lingkar_lengan" id="lingkar_lengan" class="form-control" value="<?= $periksa['lingkar_lengan'] ?>">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div id="statusGiziPreview"></div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-heart-pulse text-muted"></i> Status Gizi</span>
                                <span class="badge-required"><i class="bi bi-asterisk"></i> Wajib</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-shield-check field-icon"></i>
                                <select name="status_gizi" id="status_gizi" class="form-select fw-semibold" required>
                                    <option value="Gizi Baik (Normal)" <?= ($periksa['status_gizi'] === 'Gizi Baik (Normal)') ? 'selected' : '' ?>>Gizi Baik (Normal)</option>
                                    <option value="Berisiko Stunting" <?= ($periksa['status_gizi'] === 'Berisiko Stunting') ? 'selected' : '' ?>>Berisiko Stunting</option>
                                    <option value="Gizi Kurang" <?= ($periksa['status_gizi'] === 'Gizi Kurang') ? 'selected' : '' ?>>Gizi Kurang</option>
                                    <option value="Gizi Buruk" <?= ($periksa['status_gizi'] === 'Gizi Buruk') ? 'selected' : '' ?>>Gizi Buruk</option>
                                    <option value="Gizi Lebih" <?= ($periksa['status_gizi'] === 'Gizi Lebih') ? 'selected' : '' ?>>Gizi Lebih</option>
                                    <option value="Obesitas" <?= ($periksa['status_gizi'] === 'Obesitas') ? 'selected' : '' ?>>Obesitas</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-user-nurse text-muted"></i> Petugas Pemeriksa</span>
                                <span class="badge-optional">Petugas</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-check field-icon"></i>
                                <select name="kader_id" class="form-select">
                                    <option value="">-- Pilih Kader Pemeriksa --</option>
                                    <?php foreach ($kaderList as $k): ?>
                                        <option value="<?= $k['id'] ?>" <?= ($periksa['kader_id'] == $k['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($k['nama_kader']) ?> (<?= htmlspecialchars($k['jabatan']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Suplemen & Catatan -->
                <div class="form-section-header">
                    <div class="form-section-icon">
                        <i class="fa-solid fa-capsules"></i>
                    </div>
                    <div>
                        <h5 class="form-section-title">Intervensi Suplemen & Catatan</h5>
                        <p class="form-section-desc">Pemberian ASI, kapsul vitamin A, obat cacing, dan keluhan balita.</p>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-baby-carriage text-muted"></i> ASI Eksklusif</span>
                                <span class="badge-optional">Gizi</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-droplet-half field-icon"></i>
                                <select name="asi_eksklusif" class="form-select">
                                    <option value="Ya" <?= ($periksa['asi_eksklusif'] === 'Ya') ? 'selected' : '' ?>>Ya</option>
                                    <option value="Tidak" <?= ($periksa['asi_eksklusif'] === 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-capsules text-muted"></i> Vitamin A</span>
                                <span class="badge-optional">Suplemen</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-capsule field-icon"></i>
                                <select name="vitamin_a" class="form-select">
                                    <option value="Ya" <?= ($periksa['vitamin_a'] === 'Ya') ? 'selected' : '' ?>>Ya</option>
                                    <option value="Tidak" <?= ($periksa['vitamin_a'] === 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-tablets text-muted"></i> Obat Cacing</span>
                                <span class="badge-optional">Suplemen</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-prescription field-icon"></i>
                                <select name="obat_cacing" class="form-select">
                                    <option value="Ya" <?= ($periksa['obat_cacing'] === 'Ya') ? 'selected' : '' ?>>Ya</option>
                                    <option value="Tidak" <?= ($periksa['obat_cacing'] === 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-solid fa-virus text-muted"></i> Keluhan Balita</span>
                                <span class="badge-optional">Keluhan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <input type="text" name="keluhan" class="form-control" value="<?= htmlspecialchars($periksa['keluhan'] ?? '-') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label class="form-label">
                                <span class="form-label-title"><i class="fa-regular fa-comment-dots text-muted"></i> Catatan Posyandu</span>
                                <span class="badge-optional">Catatan</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="bi bi-chat-square-quote field-icon"></i>
                                <input type="text" name="catatan" class="form-control" value="<?= htmlspecialchars($periksa['catatan'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-4 border-top mt-4">
                    <div class="text-muted small">
                        <i class="bi bi-shield-check text-success me-1"></i> Perubahan data antropometri tersimpan langsung
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-glass-dark px-4">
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
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Obat Cacing</label>
                        <select name="obat_cacing" class="form-select">
                            <option value="Ya" <?= ($periksa['obat_cacing'] === 'Ya') ? 'selected' : '' ?>>Ya</option>
                            <option value="Tidak" <?= ($periksa['obat_cacing'] === 'Tidak') ? 'selected' : '' ?>>Tidak</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Keluhan</label>
                        <input type="text" name="keluhan" class="form-control" value="<?= htmlspecialchars($periksa['keluhan']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Catatan Saran</label>
                        <input type="text" name="catatan" class="form-control" value="<?= htmlspecialchars($periksa['catatan'] ?? '') ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
