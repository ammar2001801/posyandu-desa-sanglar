<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/lansia/detail.php
 * Kartu Kesehatan Lansia & Pencatatan Pemeriksaan PTM (Tensi, Gula Darah, Kolesterol, Asam Urat)
 */
$pageTitle  = 'Detail & Riwayat Kesehatan Lansia';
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

// Proses tambah pemeriksaan lansia baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_periksa_lansia'])) {
    verify_csrf();

    $tgl          = clean($_POST['tanggal_pemeriksaan'] ?? date('Y-m-d'));
    $bb           = !empty($_POST['berat_badan']) ? (float)$_POST['berat_badan'] : null;
    $tb           = !empty($_POST['tinggi_badan']) ? (float)$_POST['tinggi_badan'] : null;
    $imt          = ($bb && $tb && $tb > 0) ? round($bb / (($tb / 100) * ($tb / 100)), 1) : null;
    $tensi        = clean($_POST['tekanan_darah'] ?? '120/80');
    $gula         = $_POST['gula_darah'] !== '' ? (int)$_POST['gula_darah'] : null;
    $kolesterol   = $_POST['kolesterol'] !== '' ? (int)$_POST['kolesterol'] : null;
    $asam_urat    = $_POST['asam_urat'] !== '' ? (float)$_POST['asam_urat'] : null;
    $status_kes   = clean($_POST['status_kesehatan'] ?? 'Sehat / Terkontrol');
    $keluhan      = clean($_POST['keluhan'] ?? '-');
    $saran        = clean($_POST['tindakan_saran'] ?? '');
    $pemeriksa    = clean($_POST['nama_pemeriksa'] ?? $user['nama_lengkap']);

    $stmtAdd = $db->prepare("INSERT INTO pemeriksaan_lansia
        (lansia_id, kader_id, tanggal_pemeriksaan, berat_badan, tinggi_badan, imt, tekanan_darah, gula_darah, kolesterol, asam_urat, status_kesehatan, keluhan, tindakan_saran, nama_pemeriksa)
        VALUES
        (:lid, :kid, :tgl, :bb, :tb, :imt, :td, :gd, :kol, :au, :status, :keluhan, :saran, :pemeriksa)");
    $stmtAdd->execute([
        ':lid'       => $id,
        ':kid'       => $user['kader_id'],
        ':tgl'       => $tgl,
        ':bb'        => $bb,
        ':tb'        => $tb,
        ':imt'       => $imt,
        ':td'        => $tensi,
        ':gd'        => $gula,
        ':kol'       => $kolesterol,
        ':au'        => $asam_urat,
        ':status'    => $status_kes,
        ':keluhan'   => $keluhan,
        ':saran'     => $saran,
        ':pemeriksa' => $pemeriksa,
    ]);

    set_flash('success', 'Catatan pemeriksaan kesehatan lansia berhasil disimpan!');
    header('Location: ' . base_url('modules/lansia/detail.php?id=' . $id));
    exit;
}

$stmtRiwayat = $db->prepare("SELECT * FROM pemeriksaan_lansia WHERE lansia_id = :id ORDER BY tanggal_pemeriksaan DESC, id DESC");
$stmtRiwayat->execute([':id' => $id]);
$riwayatList = $stmtRiwayat->fetchAll();

$usiaThn = !empty($lansia['tanggal_lahir']) ? (new DateTime($lansia['tanggal_lahir']))->diff(new DateTime())->y : 0;
$waMsgLansia = "Assalamu'alaikum Keluarga {$lansia['nama_lansia']}, kami dari " . get_setting('nama_posyandu', 'Posyandu Desa Sanglar') . " mengingatkan jadwal pemeriksaan kesehatan Posyandu Lansia (cek tensi, gula darah & konsultasi kesehatan). Terima kasih.";
$waUrlLansia = !empty($lansia['no_telp']) ? wa_link($lansia['no_telp'], $waMsgLansia) : '';
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= base_url('modules/lansia/index.php') ?>">Data Lansia</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($lansia['nama_lansia']) ?></li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Kartu Kesehatan Posyandu Lansia</h3>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (!empty($waUrlLansia)): ?>
            <a href="<?= htmlspecialchars($waUrlLansia) ?>" target="_blank" class="btn btn-success text-white rounded-3 shadow-sm">
                <i class="bi bi-whatsapp me-1"></i> Pengingat WA
            </a>
        <?php endif; ?>
        <button type="button" class="btn btn-primary-custom btn-shine shadow-sm" data-bs-toggle="modal" data-bs-target="#modalPeriksaLansia">
            <i class="bi bi-plus-lg me-1"></i> Catat Pemeriksaan
        </button>
        <a href="<?= base_url('modules/lansia/edit.php?id=' . $lansia['id']) ?>" class="btn btn-glass-dark">
            <i class="bi bi-pencil-square me-1"></i> Edit Data
        </a>
        <button onclick="window.print()" class="btn btn-glass-dark">
            <i class="bi bi-printer me-1"></i> Cetak Kartu
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Profil Lansia -->
    <div class="col-lg-4">
        <div class="card-modern p-4 h-100">
            <div class="text-center mb-3">
                <div class="user-avatar-circle mx-auto mb-3" style="width:76px;height:76px;font-size:2rem;">
                    <i class="fa-solid fa-person-cane"></i>
                </div>
                <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($lansia['nama_lansia']) ?></h4>
                <div class="small mb-2">NIK: <?= render_nik($lansia['nik'], true) ?></div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 rounded-pill">
                    <?= $usiaThn ?> Tahun &bull; <?= ($lansia['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?>
                </span>
            </div>
            <hr>
            <div class="small d-flex flex-column gap-2">
                <div class="d-flex justify-content-between"><span class="text-muted">TTL</span><span class="fw-medium text-end"><?= htmlspecialchars($lansia['tempat_lahir'] ?: '-') ?>, <?= tgl_indo($lansia['tanggal_lahir']) ?></span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Golongan Darah</span><span class="fw-bold"><?= htmlspecialchars($lansia['golongan_darah'] ?: '-') ?></span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Keluarga</span><span class="fw-medium"><?= htmlspecialchars($lansia['nama_keluarga'] ?: '-') ?></span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Kontak WA</span><span class="fw-medium"><?= htmlspecialchars($lansia['no_telp'] ?: '-') ?></span></div>
                <div class="mt-2 p-2.5 rounded-3 bg-light">
                    <div class="text-muted small mb-1"><i class="bi bi-clipboard2-pulse me-1"></i> Riwayat Penyakit:</div>
                    <div class="fw-semibold text-dark"><?= htmlspecialchars($lansia['riwayat_penyakit'] ?: 'Tidak Ada') ?></div>
                </div>
                <div class="mt-1 p-2.5 rounded-3 bg-light">
                    <div class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i> Alamat:</div>
                    <div class="text-dark"><?= htmlspecialchars($lansia['alamat']) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Pemeriksaan Lansia -->
    <div class="col-lg-8">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <h5 class="card-title-modern"><i class="bi bi-heart-pulse-fill text-danger me-2"></i> Riwayat Pemeriksaan Lansia</h5>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-1"><?= count($riwayatList) ?> Kunjungan</span>
            </div>
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tensi (mmHg)</th>
                            <th>BB / TB / IMT</th>
                            <th>Gula / Kol / AU</th>
                            <th>Status & Saran</th>
                            <th>Pemeriksa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayatList)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-clipboard2-heart fs-2 d-block mb-2"></i>
                                    Belum ada riwayat pemeriksaan lansia. Klik tombol <strong>Catat Pemeriksaan</strong> di atas.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayatList as $r): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= tgl_indo($r['tanggal_pemeriksaan']) ?></td>
                                    <td><span class="fw-bold text-danger"><?= htmlspecialchars($r['tekanan_darah']) ?></span></td>
                                    <td class="small">
                                        <?= $r['berat_badan'] ? $r['berat_badan'] . ' kg' : '-' ?> / <?= $r['tinggi_badan'] ? $r['tinggi_badan'] . ' cm' : '-' ?>
                                        <?php if ($r['imt']): ?>
                                            <div class="text-muted">IMT: <strong><?= $r['imt'] ?></strong></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="small">
                                        <div>GD: <strong><?= $r['gula_darah'] !== null ? $r['gula_darah'] . ' mg/dL' : '-' ?></strong></div>
                                        <div>Kol: <strong><?= $r['kolesterol'] !== null ? $r['kolesterol'] . ' mg/dL' : '-' ?></strong></div>
                                        <div>AU: <strong><?= $r['asam_urat'] !== null ? $r['asam_urat'] . ' mg/dL' : '-' ?></strong></div>
                                    </td>
                                    <td>
                                        <div class="mb-1"><?= badge_status_lansia($r['status_kesehatan']) ?></div>
                                        <div class="small text-muted"><?= htmlspecialchars($r['tindakan_saran'] ?: $r['keluhan']) ?></div>
                                    </td>
                                    <td class="small"><?= htmlspecialchars($r['nama_pemeriksa']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Pemeriksaan Lansia -->
<div class="modal fade" id="modalPeriksaLansia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div style="height: 4px; background: linear-gradient(90deg, #ec4899 0%, #f472b6 50%, #a855f7 100%);"></div>
            <div class="modal-header border-bottom px-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="form-section-icon" style="width:36px;height:36px;">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Form Pemeriksaan Posyandu Lansia</h5>
                        <small class="text-muted">Catat tekanan darah, berat badan, gula darah, kolesterol & asam urat</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <?= csrf_field() ?>
                <input type="hidden" name="action_periksa_lansia" value="1">
                <div class="modal-body px-4 py-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label"><span class="form-label-title">Tanggal Periksa</span><span class="badge-required">Wajib</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-calendar-date field-icon"></i>
                                <input type="date" name="tanggal_pemeriksaan" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><span class="form-label-title">Tekanan Darah</span><span class="badge-required">Wajib</span></label>
                            <div class="input-group">
                                <input type="text" name="tekanan_darah" class="form-control" value="120/80" placeholder="120/80" required>
                                <span class="input-group-text">mmHg</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label"><span class="form-label-title">Status Kesehatan</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-shield-check field-icon"></i>
                                <select name="status_kesehatan" class="form-select">
                                    <option value="Sehat / Terkontrol">Sehat / Terkontrol</option>
                                    <option value="Hipertensi">Hipertensi</option>
                                    <option value="Risiko Diabetes">Risiko Diabetes</option>
                                    <option value="Perlu Rujukan">Perlu Rujukan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-6">
                            <label class="form-label"><span class="form-label-title">Berat Badan</span></label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="berat_badan" class="form-control" placeholder="55.0">
                                <span class="input-group-text">kg</span>
                            </div>
                        </div>
                        <div class="col-md-6 col-6">
                            <label class="form-label"><span class="form-label-title">Tinggi Badan</span></label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="tinggi_badan" class="form-control" placeholder="158.0">
                                <span class="input-group-text">cm</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <label class="form-label"><span class="form-label-title">Gula Darah</span></label>
                            <div class="input-group">
                                <input type="number" name="gula_darah" class="form-control" placeholder="110">
                                <span class="input-group-text">mg/dL</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <label class="form-label"><span class="form-label-title">Kolesterol</span></label>
                            <div class="input-group">
                                <input type="number" name="kolesterol" class="form-control" placeholder="180">
                                <span class="input-group-text">mg/dL</span>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <label class="form-label"><span class="form-label-title">Asam Urat</span></label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="asam_urat" class="form-control" placeholder="5.5">
                                <span class="input-group-text">mg/dL</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><span class="form-label-title">Keluhan Lansia</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-heart-pulse field-icon"></i>
                                <input type="text" name="keluhan" class="form-control" value="-" placeholder="Pusing, nyeri sendi, pegal, dsb.">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><span class="form-label-title">Petugas / Bidan Pemeriksa</span></label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-user-nurse field-icon"></i>
                                <input type="text" name="nama_pemeriksa" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label"><span class="form-label-title">Tindakan & Saran Kesehatan</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-journal-medical field-icon" style="top:18px;"></i>
                                <textarea name="tindakan_saran" class="form-control" rows="2" placeholder="Anjuran diet rendah garam/gula, senam lansia, konsumsi obat rutin..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 pb-4 border-top pt-3">
                    <button type="button" class="btn btn-glass-dark px-4" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-gradient-success btn-shine px-4">
                        <i class="bi bi-check2-circle"></i> Simpan Pemeriksaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
