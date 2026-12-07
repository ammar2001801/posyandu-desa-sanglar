<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/laporan/index.php
 * Pusat Laporan, Rekapitulasi Data & Export
 */
$pageTitle = 'Pusat Laporan Posyandu';
$activeMenu = 'laporan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
ensure_lansia_tables($db);

// Parameter Filter
$jenis_laporan = clean($_GET['jenis'] ?? 'pemeriksaan');
$tgl_mulai     = clean($_GET['tgl_mulai'] ?? date('Y-m-01', strtotime('-3 month')));
$tgl_selesai   = clean($_GET['tgl_selesai'] ?? date('Y-m-d'));
$filter_extra  = clean($_GET['filter_extra'] ?? '');

$reportData = [];
$reportTitle = '';
$summaryStats = [];

if ($jenis_laporan === 'pemeriksaan') {
    $reportTitle = 'Laporan Pemeriksaan & Pertumbuhan Balita';
    $sql = "
        SELECT pb.*, b.nama_balita, b.nik as nik_balita, b.jenis_kelamin, b.nama_ibu, k.nama_kader
        FROM pemeriksaan_balita pb
        JOIN balita b ON pb.balita_id = b.id
        LEFT JOIN kader k ON pb.kader_id = k.id
        WHERE pb.tanggal_pemeriksaan BETWEEN :mulai AND :selesai
    ";
    $params = [':mulai' => $tgl_mulai, ':selesai' => $tgl_selesai];
    if (!empty($filter_extra)) {
        $sql .= " AND pb.status_gizi = :extra";
        $params[':extra'] = $filter_extra;
    }
    $sql .= " ORDER BY pb.tanggal_pemeriksaan DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

    // Hitung ringkasan
    $totalStunting = 0;
    $totalNormal = 0;
    foreach ($reportData as $r) {
        if ($r['status_gizi'] === 'Berisiko Stunting') $totalStunting++;
        if ($r['status_gizi'] === 'Gizi Baik (Normal)') $totalNormal++;
    }
    $summaryStats = [
        'Total Pemeriksaan' => count($reportData) . ' kali',
        'Gizi Baik (Normal)' => $totalNormal . ' balita',
        'Berisiko Stunting'  => $totalStunting . ' balita'
    ];

} elseif ($jenis_laporan === 'ibu_hamil') {
    $reportTitle = 'Laporan Pemantauan Ibu Hamil & Risiko';
    $sql = "
        SELECT ih.*, 
        (SELECT COUNT(*) FROM pemeriksaan_ibu_hamil pih WHERE pih.ibu_hamil_id = ih.id) as total_kunjungan
        FROM ibu_hamil ih
        WHERE 1=1
    ";
    $params = [];
    if (!empty($filter_extra)) {
        $sql .= " AND ih.status_kehamilan = :extra";
        $params[':extra'] = $filter_extra;
    }
    $sql .= " ORDER BY ih.hpl ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

    $totalResti = 0;
    foreach ($reportData as $r) {
        if ($r['status_kehamilan'] === 'Risiko Tinggi (Resti)' || $r['status_kehamilan'] === 'Kekurangan Energi Kronis (KEK)') {
            $totalResti++;
        }
    }
    $summaryStats = [
        'Total Ibu Hamil' => count($reportData) . ' orang',
        'Kehamilan Berisiko / KEK' => $totalResti . ' orang'
    ];

} elseif ($jenis_laporan === 'imunisasi') {
    $reportTitle = 'Laporan Cakupan Imunisasi Balita';
    $sql = "
        SELECT i.*, b.nama_balita, b.nik as nik_balita, b.jenis_kelamin, b.nama_ibu
        FROM imunisasi i
        JOIN balita b ON i.balita_id = b.id
        WHERE i.tanggal_pemberian BETWEEN :mulai AND :selesai
    ";
    $params = [':mulai' => $tgl_mulai, ':selesai' => $tgl_selesai];
    if (!empty($filter_extra)) {
        $sql .= " AND i.jenis_imunisasi LIKE :extra";
        $params[':extra'] = "%{$filter_extra}%";
    }
    $sql .= " ORDER BY i.tanggal_pemberian DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

    $summaryStats = [
        'Total Pemberian Vaksin' => count($reportData) . ' dosis',
        'Periode Laporan' => tgl_indo($tgl_mulai) . ' s/d ' . tgl_indo($tgl_selesai)
    ];

} elseif ($jenis_laporan === 'kegiatan') {
    $reportTitle = 'Laporan Pelaksanaan Kegiatan Posyandu';
    $sql = "SELECT * FROM kegiatan_posyandu WHERE tanggal_kegiatan BETWEEN :mulai AND :selesai";
    $params = [':mulai' => $tgl_mulai, ':selesai' => $tgl_selesai];
    if (!empty($filter_extra)) {
        $sql .= " AND status_kegiatan = :extra";
        $params[':extra'] = $filter_extra;
    }
    $sql .= " ORDER BY tanggal_kegiatan DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $reportData = $stmt->fetchAll();

    $summaryStats = [
        'Total Kegiatan' => count($reportData) . ' agenda',
        'Periode Laporan' => tgl_indo($tgl_mulai) . ' s/d ' . tgl_indo($tgl_selesai)
    ];

} elseif ($jenis_laporan === 'lansia') {
    $reportTitle = 'Laporan Pelayanan & Pemeriksaan Posyandu Lansia';
    $sql = "
        SELECT l.*,
            (SELECT COUNT(*) FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id) as total_kunjungan,
            (SELECT pl.tekanan_darah FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY pl.tanggal_pemeriksaan DESC, pl.id DESC LIMIT 1) as tensi_terakhir,
            (SELECT pl.gula_darah FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY pl.tanggal_pemeriksaan DESC, pl.id DESC LIMIT 1) as gula_terakhir,
            (SELECT pl.status_kesehatan FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY pl.tanggal_pemeriksaan DESC, pl.id DESC LIMIT 1) as status_terakhir
        FROM lansia l
        WHERE l.status_aktif = 1
        ORDER BY l.nama_lansia ASC
    ";
    $reportData = $db->query($sql)->fetchAll();
    if (!empty($filter_extra)) {
        $reportData = array_values(array_filter($reportData, fn($r) => ($r['status_terakhir'] ?? '') === $filter_extra));
    }

    $totalHipertensi = 0;
    foreach ($reportData as $r) {
        if (($r['status_terakhir'] ?? '') === 'Hipertensi' || ($r['status_terakhir'] ?? '') === 'Perlu Rujukan') {
            $totalHipertensi++;
        }
    }
    $summaryStats = [
        'Total Lansia Aktif' => count($reportData) . ' orang',
        'Perlu Perhatian / Hipertensi' => $totalHipertensi . ' orang'
    ];
}

// Build query string untuk ekspor dan cetak
$queryParams = http_build_query([
    'jenis'        => $jenis_laporan,
    'tgl_mulai'    => $tgl_mulai,
    'tgl_selesai'  => $tgl_selesai,
    'filter_extra' => $filter_extra
]);
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Pusat Laporan & Rekapitulasi</h3>
        <p class="text-muted mb-0">Cetak dan unduh laporan resmi Posyandu dalam format PDF atau Excel.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('modules/laporan/cetak.php?' . $queryParams) ?>" target="_blank" class="btn btn-primary-custom btn-shine shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak / Export PDF
        </a>
        <a href="<?= base_url('modules/laporan/export-excel.php?' . $queryParams) ?>" class="btn btn-glass-dark">
            <i class="fa-solid fa-file-excel text-success me-1"></i> Export ke Excel
        </a>
    </div>
</div>

<!-- Filter Selection Card -->
<div class="card-form-wrapper p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 form-section-header mb-3 pb-2">
        <div class="d-flex align-items-center gap-2">
            <div class="form-section-icon">
                <i class="bi bi-funnel"></i>
            </div>
            <div>
                <h5 class="form-section-title">Filter & Parameter Laporan</h5>
                <p class="form-section-desc">Pilih kategori modul dan rentang tanggal pelaporan.</p>
            </div>
        </div>
        <!-- Preset Periode Cepat -->
        <?php if (!in_array($jenis_laporan, ['ibu_hamil', 'lansia'])): ?>
            <div class="d-flex flex-wrap align-items-center gap-1.5">
                <span class="small text-muted fw-semibold me-1"><i class="bi bi-clock-history"></i> Cepat:</span>
                <a href="<?= base_url('modules/laporan/index.php?jenis='.$jenis_laporan.'&tgl_mulai='.date('Y-m-01').'&tgl_selesai='.date('Y-m-d')) ?>" class="badge bg-light text-dark border text-decoration-none py-1 px-2">Bulan Ini</a>
                <a href="<?= base_url('modules/laporan/index.php?jenis='.$jenis_laporan.'&tgl_mulai='.date('Y-m-01', strtotime('-3 month')).'&tgl_selesai='.date('Y-m-d')) ?>" class="badge bg-light text-dark border text-decoration-none py-1 px-2">3 Bulan</a>
                <a href="<?= base_url('modules/laporan/index.php?jenis='.$jenis_laporan.'&tgl_mulai='.date('Y-01-01').'&tgl_selesai='.date('Y-m-d')) ?>" class="badge bg-light text-dark border text-decoration-none py-1 px-2">Tahun Ini</a>
                <a href="<?= base_url('modules/laporan/index.php?jenis='.$jenis_laporan.'&tgl_mulai=2025-01-01&tgl_selesai='.date('Y-m-d')) ?>" class="badge bg-light text-dark border text-decoration-none py-1 px-2">Semua Data</a>
            </div>
        <?php endif; ?>
    </div>
    <form method="GET" action="" class="row g-3 align-items-end">
        <div class="col-md-3">
            <div class="form-group-modern mb-0">
                <label class="form-label"><span class="form-label-title"><i class="bi bi-file-earmark-text text-muted"></i> Jenis Laporan</span></label>
                <div class="input-icon-group">
                    <i class="bi bi-journal-check field-icon"></i>
                    <select name="jenis" class="form-select" onchange="this.form.submit()">
                        <option value="pemeriksaan" <?= ($jenis_laporan === 'pemeriksaan') ? 'selected' : '' ?>>1. Laporan Pemeriksaan Balita</option>
                        <option value="ibu_hamil" <?= ($jenis_laporan === 'ibu_hamil') ? 'selected' : '' ?>>2. Laporan Ibu Hamil</option>
                        <option value="imunisasi" <?= ($jenis_laporan === 'imunisasi') ? 'selected' : '' ?>>3. Laporan Imunisasi Balita</option>
                        <option value="kegiatan" <?= ($jenis_laporan === 'kegiatan') ? 'selected' : '' ?>>4. Laporan Kegiatan Posyandu</option>
                        <option value="lansia" <?= ($jenis_laporan === 'lansia') ? 'selected' : '' ?>>5. Laporan Posyandu Lansia</option>
                    </select>
                </div>
            </div>
        </div>

        <?php if (!in_array($jenis_laporan, ['ibu_hamil', 'lansia'])): ?>
            <div class="col-md-3">
                <div class="form-group-modern mb-0">
                    <label class="form-label"><span class="form-label-title"><i class="bi bi-calendar-event text-muted"></i> Tanggal Mulai</span></label>
                    <div class="input-icon-group">
                        <i class="bi bi-calendar-date field-icon"></i>
                        <input type="date" name="tgl_mulai" class="form-control" value="<?= $tgl_mulai ?>">
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group-modern mb-0">
                    <label class="form-label"><span class="form-label-title"><i class="bi bi-calendar-check text-muted"></i> Tanggal Selesai</span></label>
                    <div class="input-icon-group">
                        <i class="bi bi-calendar-check field-icon"></i>
                        <input type="date" name="tgl_selesai" class="form-control" value="<?= $tgl_selesai ?>">
                    </div>
                </div>
            </div>
        <?php elseif ($jenis_laporan === 'ibu_hamil'): ?>
            <div class="col-md-6">
                <div class="form-group-modern mb-0">
                    <label class="form-label"><span class="form-label-title"><i class="bi bi-heart-pulse text-muted"></i> Filter Status Kehamilan</span></label>
                    <div class="input-icon-group">
                        <i class="bi bi-filter-circle field-icon"></i>
                        <select name="filter_extra" class="form-select">
                            <option value="">Semua Status Kehamilan</option>
                            <option value="Normal" <?= ($filter_extra === 'Normal') ? 'selected' : '' ?>>Normal</option>
                            <option value="Risiko Tinggi (Resti)" <?= ($filter_extra === 'Risiko Tinggi (Resti)') ? 'selected' : '' ?>>Risiko Tinggi (Resti)</option>
                            <option value="Kekurangan Energi Kronis (KEK)" <?= ($filter_extra === 'Kekurangan Energi Kronis (KEK)') ? 'selected' : '' ?>>Kekurangan Energi Kronis (KEK)</option>
                        </select>
                    </div>
                </div>
            </div>
        <?php elseif ($jenis_laporan === 'lansia'): ?>
            <div class="col-md-6">
                <div class="form-group-modern mb-0">
                    <label class="form-label"><span class="form-label-title"><i class="fa-solid fa-person-cane text-muted"></i> Filter Status Kesehatan Lansia</span></label>
                    <div class="input-icon-group">
                        <i class="bi bi-filter-circle field-icon"></i>
                        <select name="filter_extra" class="form-select">
                            <option value="">Semua Status Kesehatan</option>
                            <option value="Sehat / Terkontrol" <?= ($filter_extra === 'Sehat / Terkontrol') ? 'selected' : '' ?>>Sehat / Terkontrol</option>
                            <option value="Hipertensi" <?= ($filter_extra === 'Hipertensi') ? 'selected' : '' ?>>Hipertensi</option>
                            <option value="Risiko Diabetes" <?= ($filter_extra === 'Risiko Diabetes') ? 'selected' : '' ?>>Risiko Diabetes</option>
                            <option value="Perlu Rujukan" <?= ($filter_extra === 'Perlu Rujukan') ? 'selected' : '' ?>>Perlu Rujukan</option>
                        </select>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($jenis_laporan === 'pemeriksaan'): ?>
            <div class="col-md-3">
                <div class="form-group-modern mb-0">
                    <label class="form-label"><span class="form-label-title"><i class="bi bi-shield-check text-muted"></i> Status Gizi Spesifik</span></label>
                    <div class="input-icon-group">
                        <i class="bi bi-check2-circle field-icon"></i>
                        <select name="filter_extra" class="form-select">
                            <option value="">Semua Status Gizi</option>
                            <option value="Berisiko Stunting" <?= ($filter_extra === 'Berisiko Stunting') ? 'selected' : '' ?>>Khusus: Berisiko Stunting</option>
                            <option value="Gizi Kurang" <?= ($filter_extra === 'Gizi Kurang') ? 'selected' : '' ?>>Gizi Kurang</option>
                            <option value="Gizi Baik (Normal)" <?= ($filter_extra === 'Gizi Baik (Normal)') ? 'selected' : '' ?>>Gizi Baik (Normal)</option>
                        </select>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1">
                <i class="bi bi-funnel-fill"></i> Terapkan Filter
            </button>
            <a href="<?= base_url('modules/laporan/index.php?jenis=' . $jenis_laporan) ?>" class="btn btn-glass-dark" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>
</div>

<!-- Ringkasan Statistik Laporan -->
<div class="row g-3 mb-4">
    <?php foreach ($summaryStats as $label => $val): ?>
        <div class="col-md-4">
            <div class="card-modern p-3 border-start border-4 border-success">
                <div class="small text-muted"><?= htmlspecialchars($label) ?></div>
                <div class="fs-4 fw-bold text-dark"><?= htmlspecialchars($val) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Table Card Preview Laporan -->
<div class="card-modern">
    <div class="card-header-modern">
        <h5 class="card-title-modern"><?= $reportTitle ?></h5>
        <span class="badge bg-light text-dark border"><?= count($reportData) ?> Data Ditemukan</span>
    </div>

    <div class="table-responsive">
        <?php if ($jenis_laporan === 'pemeriksaan'): ?>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Balita</th>
                        <th>Jenis Kelamin</th>
                        <th>Nama Ibu</th>
                        <th>Usia</th>
                        <th>BB</th>
                        <th>TB</th>
                        <th>LK</th>
                        <th>LiLA</th>
                        <th>Status Gizi</th>
                        <th>Vit A / Obat</th>
                        <th>Kader</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reportData)): ?>
                        <tr><td colspan="13" class="text-center py-4 text-muted">Tidak ada data untuk periode ini.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($reportData as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= date('d/m/Y', strtotime($r['tanggal_pemeriksaan'])) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['nama_balita']) ?></td>
                                <td><?= ($r['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                                <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                                <td><?= $r['usia_bulan'] ?> Bln</td>
                                <td><?= $r['berat_badan'] ?> kg</td>
                                <td><?= $r['tinggi_badan'] ?> cm</td>
                                <td><?= $r['lingkar_kepala'] ?: '-' ?></td>
                                <td><?= $r['lingkar_lengan'] ?: '-' ?></td>
                                <td><?= badge_status_gizi($r['status_gizi']) ?></td>
                                <td><?= ($r['vitamin_a'] === 'Ya' ? 'Vit A ' : '') . ($r['obat_cacing'] === 'Ya' ? 'Obat Cacing' : '') ?: '-' ?></td>
                                <td><?= htmlspecialchars($r['nama_kader'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($jenis_laporan === 'ibu_hamil'): ?>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Ibu</th>
                        <th>NIK</th>
                        <th>Nama Suami</th>
                        <th>Usia Kehamilan</th>
                        <th>Hari Perkiraan Lahir (HPL)</th>
                        <th>No. Telp</th>
                        <th>Alamat</th>
                        <th>Status Kehamilan</th>
                        <th>Jml ANC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reportData)): ?>
                        <tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada data ibu hamil.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($reportData as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['nama_ibu']) ?></td>
                                <td><?= render_nik($r['nik']) ?></td>
                                <td><?= htmlspecialchars($r['nama_suami'] ?: '-') ?></td>
                                <td><?= $r['usia_kehamilan'] ?> Minggu</td>
                                <td><?= tgl_indo($r['hpl']) ?></td>
                                <td><?= htmlspecialchars($r['no_telp']) ?></td>
                                <td><?= htmlspecialchars($r['alamat']) ?></td>
                                <td><?= badge_status_hamil($r['status_kehamilan']) ?></td>
                                <td><?= $r['total_kunjungan'] ?> kali</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($jenis_laporan === 'imunisasi'): ?>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pemberian</th>
                        <th>Nama Balita</th>
                        <th>Jenis Kelamin</th>
                        <th>Nama Ibu</th>
                        <th>Jenis Imunisasi</th>
                        <th>Dosis</th>
                        <th>Petugas / Bidan</th>
                        <th>Jadwal Berikutnya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reportData)): ?>
                        <tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada data imunisasi pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($reportData as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= tgl_indo($r['tanggal_pemberian']) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['nama_balita']) ?></td>
                                <td><?= ($r['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?></td>
                                <td><?= htmlspecialchars($r['nama_ibu']) ?></td>
                                <td><span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($r['jenis_imunisasi']) ?></span></td>
                                <td><?= htmlspecialchars($r['dosis']) ?></td>
                                <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
                                <td><?= $r['jadwal_berikutnya'] ? tgl_indo($r['jadwal_berikutnya']) : '-' ?></td>
                                <td><span class="badge bg-success-subtle text-success"><?= htmlspecialchars($r['status_imunisasi']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($jenis_laporan === 'kegiatan'): ?>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pelaksanaan</th>
                        <th>Nama Kegiatan</th>
                        <th>Waktu</th>
                        <th>Lokasi</th>
                        <th>Penanggung Jawab</th>
                        <th>Target Peserta</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reportData)): ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada kegiatan pada periode ini.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($reportData as $r): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= tgl_indo($r['tanggal_kegiatan']) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['nama_kegiatan']) ?></td>
                                <td><?= substr($r['waktu_mulai'], 0, 5) ?> - <?= substr($r['waktu_selesai'], 0, 5) ?> WIB</td>
                                <td><?= htmlspecialchars($r['lokasi']) ?></td>
                                <td><?= htmlspecialchars($r['nama_petugas']) ?></td>
                                <td><?= htmlspecialchars($r['target_peserta']) ?></td>
                                <td><?= badge_status_kegiatan($r['status_kegiatan']) ?></td>
                                <td class="small"><?= htmlspecialchars($r['keterangan'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        <?php elseif ($jenis_laporan === 'lansia'): ?>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lansia</th>
                        <th>NIK</th>
                        <th>JK / Usia</th>
                        <th>Keluarga / Pendamping</th>
                        <th>No. Telp</th>
                        <th>Tensi / Gula Terakhir</th>
                        <th>Status Kesehatan</th>
                        <th>Jml Periksa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reportData)): ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted">Tidak ada data lansia terdaftar.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($reportData as $r): ?>
                            <?php $umurThn = !empty($r['tanggal_lahir']) ? (new DateTime($r['tanggal_lahir']))->diff(new DateTime())->y : '-'; ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($r['nama_lansia']) ?></td>
                                <td><?= render_nik($r['nik']) ?></td>
                                <td><?= ($r['jenis_kelamin'] === 'L') ? 'L' : 'P' ?> &bull; <?= $umurThn ?> Thn</td>
                                <td><?= htmlspecialchars($r['nama_keluarga'] ?: '-') ?></td>
                                <td><?= htmlspecialchars($r['no_telp'] ?: '-') ?></td>
                                <td>
                                    <?= $r['tensi_terakhir'] ? htmlspecialchars($r['tensi_terakhir']) . ' mmHg' : '-' ?>
                                    <?= $r['gula_terakhir'] ? ' / ' . (int)$r['gula_terakhir'] . ' mg/dL' : '' ?>
                                </td>
                                <td><?= $r['status_terakhir'] ? badge_status_lansia($r['status_terakhir']) : '<span class="badge bg-light text-muted">Belum diperiksa</span>' ?></td>
                                <td><?= (int)$r['total_kunjungan'] ?> kali</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
