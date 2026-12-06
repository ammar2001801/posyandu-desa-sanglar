<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/dashboard/index.php
 * Next-Gen 2026 Asymmetric Bento-Grid Dashboard
 */
$pageTitle = 'Dashboard Utama';
$activeMenu = 'dashboard';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
ensure_lansia_tables($db);

// 1. STATISTIK UTAMA
$totalBalita = (int)$db->query("SELECT COUNT(*) FROM balita WHERE status_aktif = 1")->fetchColumn();
$totalBumil  = (int)$db->query("SELECT COUNT(*) FROM ibu_hamil WHERE status_kehamilan != 'Selesai'")->fetchColumn();
$totalLansia = (int)$db->query("SELECT COUNT(*) FROM lansia WHERE status_aktif = 1")->fetchColumn();
$totalKader  = (int)$db->query("SELECT COUNT(*) FROM kader WHERE status_aktif = 1")->fetchColumn();

$totalSasaran = $totalBalita + $totalBumil + $totalLansia;

// Total Pemeriksaan Bulan Ini (Kompatibel MySQL & SQLite)
$stmtPeriksaBulan = $db->prepare("SELECT COUNT(*) FROM pemeriksaan_balita WHERE tanggal_pemeriksaan LIKE :ym");
$stmtPeriksaBulan->execute([':ym' => date('Y-m') . '%']);
$totalPeriksaBulanIni = (int)$stmtPeriksaBulan->fetchColumn();
if ($totalPeriksaBulanIni === 0) {
    $totalPeriksaBulanIni = (int)$db->query("SELECT COUNT(*) FROM pemeriksaan_balita")->fetchColumn();
}
$totalPeriksaLansia = (int)$db->query("SELECT COUNT(*) FROM pemeriksaan_lansia")->fetchColumn();
$totalPemeriksaanAll = $totalPeriksaBulanIni + $totalPeriksaLansia;

// 2. STATISTIK STATUS GIZI TERBARU DARI SETIAP BALITA
$sqlGizi = "
    SELECT 
        SUM(CASE WHEN pb.status_gizi = 'Gizi Baik (Normal)' THEN 1 ELSE 0 END) as normal_count,
        SUM(CASE WHEN pb.status_gizi = 'Berisiko Stunting' THEN 1 ELSE 0 END) as stunting_count,
        SUM(CASE WHEN pb.status_gizi = 'Gizi Kurang' THEN 1 ELSE 0 END) as kurang_count,
        SUM(CASE WHEN pb.status_gizi = 'Gizi Buruk' THEN 1 ELSE 0 END) as buruk_count,
        SUM(CASE WHEN pb.status_gizi IN ('Gizi Lebih', 'Obesitas') THEN 1 ELSE 0 END) as lebih_count
    FROM pemeriksaan_balita pb
    INNER JOIN (
        SELECT balita_id, MAX(id) as max_id
        FROM pemeriksaan_balita
        GROUP BY balita_id
    ) latest ON pb.id = latest.max_id
";
$giziStats = $db->query($sqlGizi)->fetch() ?: [
    'normal_count' => 0, 'stunting_count' => 0, 'kurang_count' => 0, 'buruk_count' => 0, 'lebih_count' => 0
];

$cntNormal   = (int)$giziStats['normal_count'];
$cntStunting = (int)$giziStats['stunting_count'];
$cntKurang   = (int)$giziStats['kurang_count'] + (int)$giziStats['buruk_count'];
$cntLebih    = (int)$giziStats['lebih_count'];
$totalGiziAll = $cntNormal + $cntStunting + $cntKurang + $cntLebih;

$pctNormal   = $totalGiziAll > 0 ? round(($cntNormal / $totalGiziAll) * 100) : 0;
$pctStunting = $totalGiziAll > 0 ? round(($cntStunting / $totalGiziAll) * 100) : 0;
$pctKurang   = $totalGiziAll > 0 ? round(($cntKurang / $totalGiziAll) * 100) : 0;
$pctLebih    = $totalGiziAll > 0 ? round(($cntLebih / $totalGiziAll) * 100) : 0;

// SVG Ring Dashoffset (radius 34 => circumference = 2 * pi * 34 ≈ 213.6)
$ringPct = $totalGiziAll > 0 ? $pctNormal : 100;
$ringOffset = round(213.6 * (1 - ($ringPct / 100)), 1);

// 3. DATA GRAFIK KUNJUNGAN 6 BULAN TERAKHIR
$kunjunganData = $db->query("
    SELECT SUBSTR(tanggal_pemeriksaan, 1, 7) as periode, COUNT(*) as total_kunjungan
    FROM pemeriksaan_balita
    GROUP BY SUBSTR(tanggal_pemeriksaan, 1, 7)
    ORDER BY periode ASC
    LIMIT 6
")->fetchAll();

$chartKunjunganLabels = [];
$chartKunjunganValues = [];
foreach ($kunjunganData as $row) {
    $chartKunjunganLabels[] = date('M Y', strtotime($row['periode'] . '-01'));
    $chartKunjunganValues[] = (int)$row['total_kunjungan'];
}
if (empty($chartKunjunganLabels)) {
    $chartKunjunganLabels = ['Belum Ada Data'];
    $chartKunjunganValues = [0];
}

// 4. DATA GRAFIK PERTUMBUHAN (BB & TB)
$rawTumbuh = $db->query("SELECT usia_bulan, berat_badan, tinggi_badan FROM pemeriksaan_balita WHERE usia_bulan <= 36")->fetchAll();
$kelompokMap = [];
foreach ($rawTumbuh as $rt) {
    $grp = (int)(floor((int)$rt['usia_bulan'] / 6) * 6);
    if (!isset($kelompokMap[$grp])) {
        $kelompokMap[$grp] = ['bb_sum' => 0.0, 'tb_sum' => 0.0, 'cnt' => 0];
    }
    $kelompokMap[$grp]['bb_sum'] += (float)$rt['berat_badan'];
    $kelompokMap[$grp]['tb_sum'] += (float)$rt['tinggi_badan'];
    $kelompokMap[$grp]['cnt']++;
}
ksort($kelompokMap);
$tumbuhLabels = [];
$tumbuhBB = [];
$tumbuhTB = [];
foreach ($kelompokMap as $grp => $agg) {
    $tumbuhLabels[] = $grp . '-' . ($grp + 5) . ' bln';
    $tumbuhBB[] = round($agg['bb_sum'] / $agg['cnt'], 2);
    $tumbuhTB[] = round($agg['tb_sum'] / $agg['cnt'], 1);
}

// 5. AKTIVITAS PEMERIKSAAN TERBARU
$pemeriksaanTerbaru = $db->query("
    SELECT pb.*, b.nama_balita, b.jenis_kelamin, b.nik as nik_balita
    FROM pemeriksaan_balita pb
    JOIN balita b ON pb.balita_id = b.id
    ORDER BY pb.tanggal_pemeriksaan DESC, pb.id DESC
    LIMIT 6
")->fetchAll();

// 6. JADWAL KEGIATAN MENDATANG
$kegiatanMendatang = $db->query("
    SELECT * FROM kegiatan_posyandu 
    ORDER BY tanggal_kegiatan ASC 
    LIMIT 4
")->fetchAll();
?>

<!-- Organic Curved Aurora Hero Banner -->
<div class="hero-mesh-banner">
    <svg class="hero-ecg-wave" viewBox="0 0 1200 90" preserveAspectRatio="none">
        <path d="M0,50 C150,90 320,10 520,50 C700,85 880,15 1200,45 L1200,90 L0,90 Z" fill="#ffffff"/>
    </svg>
    <div class="row align-items-center g-3 position-relative" style="z-index:2;">
        <div class="col-lg-8">
            <div class="badge-glass mb-2.5">
                <span class="pulse-dot"></span>
                <span>SIPOSYANDU DIGITAL</span>
                <span class="badge bg-white text-pink rounded-pill px-2 py-0.5 ms-1" style="font-size: 0.65rem;">LIVE</span>
            </div>
            <h2 class="fw-extrabold text-white mb-2" style="letter-spacing: -0.025em;">
                Halo, <?= htmlspecialchars($user['nama_lengkap']) ?>!
            </h2>
            <p class="text-white text-opacity-90 mb-3" style="max-width: 590px; font-size: 0.93rem;">
                <?= htmlspecialchars(get_setting('nama_posyandu', 'Posyandu Desa Sanglar')) ?> &bull; Pelayanan kesehatan terpadu modern bagi <strong>Balita, Ibu Hamil &amp; Lansia</strong> dengan perlindungan privasi NIK transparan.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('modules/pemeriksaan/tambah.php') ?>" class="btn btn-glass btn-shine">
                    <i class="fa-solid fa-stethoscope"></i> Periksa Balita
                </a>
                <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass btn-shine">
                    <i class="fa-solid fa-person-cane"></i> Layanan Lansia
                </a>
                <a href="<?= base_url('modules/imunisasi/tambah.php') ?>" class="btn btn-glass btn-shine">
                    <i class="fa-solid fa-syringe"></i> Imunisasi
                </a>
                <a href="<?= base_url('portal.php') ?>" target="_blank" class="btn btn-light text-pink rounded-pill fw-bold shadow-sm px-3.5">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Portal Warga
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end d-none d-lg-block">
            <div class="card-glass p-3.5 rounded-4 d-inline-block text-start" style="min-width: 245px; border-radius: 24px !important;">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="small text-white text-opacity-75"><i class="bi bi-clock me-1"></i> Waktu Layanan</span>
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill" style="font-size:0.65rem;">WIB</span>
                </div>
                <div class="fs-3 fw-bold text-white mb-2" id="liveClockWidget" style="letter-spacing: -0.02em;"><?= date('H:i:s') ?> WIB</div>
                <div class="small text-white text-opacity-90 border-top border-white border-opacity-25 pt-2">
                    <i class="bi bi-calendar3 me-1"></i> <?= tgl_indo(date('Y-m-d')) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ASYMMETRIC BENTO-GRID KPI SECTION -->
<div class="row g-3 mb-4">
    <!-- Left Signature Gradient Bento Tile: Total Sasaran Terpadu + SVG Ring -->
    <div class="col-12 col-xl-4">
        <div class="bento-hero-tile h-100 d-flex flex-column justify-content-between">
            <div class="d-flex align-items-center justify-content-between gap-3 position-relative" style="z-index:2;">
                <div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1 mb-2" style="font-size:0.7rem;">
                        <i class="bi bi-stars me-1"></i> RINGKASAN TERPADU
                    </span>
                    <div class="display-5 fw-extrabold text-white mb-0" style="line-height:1.05;"><?= $totalSasaran ?></div>
                    <div class="small text-white text-opacity-85 fw-medium mt-1">Total Warga Terpantau Aktif</div>
                </div>
                <!-- SVG Circular Health Ring -->
                <div class="position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="width: 84px; height: 84px;">
                    <svg width="84" height="84" viewBox="0 0 84 84" style="transform: rotate(-90deg);">
                        <circle cx="42" cy="42" r="34" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="7"/>
                        <circle cx="42" cy="42" r="34" fill="none" stroke="#ffffff" stroke-width="7" stroke-linecap="round"
                                stroke-dasharray="213.6" stroke-dashoffset="<?= $ringOffset ?>"/>
                    </svg>
                    <div class="position-absolute text-center">
                        <div class="fw-bold text-white" style="font-size: 0.95rem; line-height:1;"><?= $totalGiziAll > 0 ? $pctNormal . '%' : 'Siap' ?></div>
                        <div class="text-white text-opacity-75" style="font-size: 0.58rem;">Gizi Baik</div>
                    </div>
                </div>
            </div>

            <div class="row g-2 mt-3 pt-3 border-top border-white border-opacity-20 position-relative" style="z-index:2;">
                <div class="col-4">
                    <div class="rounded-4 p-2 text-center" style="background: rgba(255,255,255,0.16);">
                        <div class="fw-bold fs-6"><?= $totalBalita ?></div>
                        <div style="font-size:0.68rem;" class="text-white text-opacity-85">Balita</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="rounded-4 p-2 text-center" style="background: rgba(255,255,255,0.16);">
                        <div class="fw-bold fs-6"><?= $totalBumil ?></div>
                        <div style="font-size:0.68rem;" class="text-white text-opacity-85">Ibu Hamil</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="rounded-4 p-2 text-center" style="background: rgba(255,255,255,0.16);">
                        <div class="fw-bold fs-6"><?= $totalLansia ?></div>
                        <div style="font-size:0.68rem;" class="text-white text-opacity-85">Lansia</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right 2x2 Organic Squircle Stat Pods -->
    <div class="col-12 col-xl-8">
        <div class="row g-3 h-100">
            <div class="col-6 col-md-3 col-xl-6">
                <a href="<?= base_url('modules/balita/index.php') ?>" class="text-decoration-none d-block h-100">
                    <div class="bento-stat-pod pod-pink">
                        <i class="fa-solid fa-baby pod-watermark"></i>
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="pod-orb"><i class="fa-solid fa-baby"></i></div>
                            <span class="badge bg-pink-subtle text-pink rounded-pill px-2.5 py-1" style="font-size:0.68rem;">KMS Digital</span>
                        </div>
                        <div class="mt-3">
                            <div class="bento-stat-value"><?= $totalBalita ?></div>
                            <div class="bento-stat-label">Balita Terdaftar</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3 col-xl-6">
                <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="text-decoration-none d-block h-100">
                    <div class="bento-stat-pod pod-rose">
                        <i class="fa-solid fa-person-pregnant pod-watermark"></i>
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="pod-orb"><i class="fa-solid fa-person-pregnant"></i></div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1" style="font-size:0.68rem;">ANC Rutin</span>
                        </div>
                        <div class="mt-3">
                            <div class="bento-stat-value"><?= $totalBumil ?></div>
                            <div class="bento-stat-label">Ibu Hamil Aktif</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3 col-xl-6">
                <a href="<?= base_url('modules/lansia/index.php') ?>" class="text-decoration-none d-block h-100">
                    <div class="bento-stat-pod pod-purple">
                        <i class="fa-solid fa-person-cane pod-watermark"></i>
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="pod-orb"><i class="fa-solid fa-person-cane"></i></div>
                            <span class="badge rounded-pill px-2.5 py-1" style="background:#f3e8ff;color:#9333ea;font-size:0.68rem;">Posyandu Lansia</span>
                        </div>
                        <div class="mt-3">
                            <div class="bento-stat-value"><?= $totalLansia ?></div>
                            <div class="bento-stat-label">Lansia Terpantau</div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3 col-xl-6">
                <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="text-decoration-none d-block h-100">
                    <div class="bento-stat-pod pod-amber">
                        <i class="fa-solid fa-clipboard-check pod-watermark"></i>
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="pod-orb"><i class="fa-solid fa-clipboard-check"></i></div>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1" style="font-size:0.68rem;">
                                <i class="fa-solid fa-user-nurse me-1"></i><?= $totalKader ?> Kader
                            </span>
                        </div>
                        <div class="mt-3">
                            <div class="bento-stat-value"><?= $totalPemeriksaanAll ?></div>
                            <div class="bento-stat-label">Total Pemeriksaan</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- INTERACTIVE VISUAL PROPORTIONAL HEALTH RIBBON (GIZI BALITA) -->
<div class="gizi-ribbon-card mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2.5">
            <div class="form-section-icon" style="width:38px;height:38px;font-size:1rem;">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-0">Radar Status Gizi &amp; Pencegahan Stunting Balita</h6>
                <div class="small text-muted">Proporsi hasil pengukuran antropometri terakhir sesuai standar Kemenkes RI</div>
            </div>
        </div>
        <span class="badge bg-pink-subtle text-pink border border-pink-subtle rounded-pill px-3 py-1.5 fw-bold">
            <?= $totalGiziAll ?> Balita Terukur
        </span>
    </div>

    <!-- Segmented Visual Bar -->
    <div class="gizi-progress-track mb-3">
        <?php if ($totalGiziAll > 0): ?>
            <?php if ($pctNormal > 0): ?><div class="gizi-progress-seg" style="width:<?= $pctNormal ?>%; background: linear-gradient(90deg, #10b981, #34d399);" title="Gizi Normal: <?= $cntNormal ?>"></div><?php endif; ?>
            <?php if ($pctStunting > 0): ?><div class="gizi-progress-seg" style="width:<?= $pctStunting ?>%; background: linear-gradient(90deg, #f43f5e, #e11d48);" title="Risiko Stunting: <?= $cntStunting ?>"></div><?php endif; ?>
            <?php if ($pctKurang > 0): ?><div class="gizi-progress-seg" style="width:<?= $pctKurang ?>%; background: linear-gradient(90deg, #f59e0b, #fbbf24);" title="Gizi Kurang: <?= $cntKurang ?>"></div><?php endif; ?>
            <?php if ($pctLebih > 0): ?><div class="gizi-progress-seg" style="width:<?= $pctLebih ?>%; background: linear-gradient(90deg, #a855f7, #c084fc);" title="Gizi Lebih: <?= $cntLebih ?>"></div><?php endif; ?>
        <?php else: ?>
            <div class="gizi-progress-seg" style="width:100%; background: linear-gradient(90deg, #fbcfe8, #f9a8d4); opacity:0.55;"></div>
        <?php endif; ?>
    </div>

    <!-- 4 Glossy Pill Indicators -->
    <div class="row g-2">
        <div class="col-6 col-lg-3">
            <div class="gizi-pill-item">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle text-success flex-shrink-0" style="width:34px;height:34px;">
                    <i class="bi bi-shield-check"></i>
                </span>
                <div class="min-w-0">
                    <div class="fw-bold text-dark lh-1"><?= $cntNormal ?> Anak</div>
                    <div class="text-muted text-truncate" style="font-size:0.74rem;">Gizi Normal (<?= $pctNormal ?>%)</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gizi-pill-item">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger flex-shrink-0" style="width:34px;height:34px;">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </span>
                <div class="min-w-0">
                    <div class="fw-bold text-danger lh-1"><?= $cntStunting ?> Anak</div>
                    <div class="text-muted text-truncate" style="font-size:0.74rem;">Risiko Stunting (<?= $pctStunting ?>%)</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gizi-pill-item">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning-emphasis flex-shrink-0" style="width:34px;height:34px;">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </span>
                <div class="min-w-0">
                    <div class="fw-bold text-warning-emphasis lh-1"><?= $cntKurang ?> Anak</div>
                    <div class="text-muted text-truncate" style="font-size:0.74rem;">Gizi Kurang (<?= $pctKurang ?>%)</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="gizi-pill-item">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle flex-shrink-0" style="width:34px;height:34px;background:#f3e8ff;color:#9333ea;">
                    <i class="bi bi-arrow-up-circle-fill"></i>
                </span>
                <div class="min-w-0">
                    <div class="fw-bold lh-1" style="color:#7e22ce;"><?= $cntLebih ?> Anak</div>
                    <div class="text-muted text-truncate" style="font-size:0.74rem;">Gizi Lebih (<?= $pctLebih ?>%)</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FLOATING GLASS CHART PODS -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <div>
                    <h5 class="card-title-modern">Kurva Pertumbuhan Balita</h5>
                    <div class="small text-muted">Rata-rata Berat Badan (kg) &amp; Tinggi Badan (cm) per kelompok usia</div>
                </div>
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill">
                    <i class="bi bi-graph-up me-1"></i> Kemenkes RI
                </span>
            </div>
            <div class="p-3 p-md-4">
                <div style="height: 300px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <h5 class="card-title-modern">Komposisi Gizi</h5>
                <span class="badge bg-pink-subtle text-pink px-2.5 py-1 rounded-pill">Aktif</span>
            </div>
            <div class="p-3 p-md-4 d-flex flex-column align-items-center justify-content-center">
                <div class="position-relative" style="height: 225px; width: 100%; max-width: 240px;">
                    <canvas id="nutritionDonutChart"></canvas>
                    <div class="position-absolute top-50 start-50 translate-middle text-center pointer-events-none">
                        <div class="fs-3 fw-extrabold text-dark lh-1"><?= $totalGiziAll ?></div>
                        <div class="small text-muted" style="font-size:0.7rem;">Terukur</div>
                    </div>
                </div>
                <div class="row w-100 text-center mt-3 g-2 pt-3 border-top border-pink-subtle">
                    <div class="col-6">
                        <span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background:#10b981;"></span>
                        <span class="small text-muted">Normal: <strong><?= $cntNormal ?></strong></span>
                    </div>
                    <div class="col-6">
                        <span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background:#f43f5e;"></span>
                        <span class="small text-muted">Stunting: <strong><?= $cntStunting ?></strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern">
                <div>
                    <h5 class="card-title-modern">Tren Kunjungan Posyandu</h5>
                    <div class="small text-muted">Total kunjungan pemeriksaan balita 6 bulan terakhir</div>
                </div>
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill">
                    <i class="bi bi-bar-chart-fill me-1"></i> Analitik Bulanan
                </span>
            </div>
            <div class="p-3 p-md-4">
                <div style="height: 220px;">
                    <canvas id="visitBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AKTIVITAS TERBARU & TIMELINE JADWAL POSYANDU -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-pink fs-5"></i>
                    <h5 class="card-title-modern">Aktivitas Pemeriksaan Terbaru</h5>
                </div>
                <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-sm btn-glass-dark rounded-pill px-3">
                    Lihat Semua <i class="bi bi-chevron-right ms-1"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Balita</th>
                            <th>Usia</th>
                            <th>BB / TB</th>
                            <th>Status Gizi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pemeriksaanTerbaru)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width:56px;height:56px;background:#fdf2f8;color:#ec4899;font-size:1.4rem;">
                                        <i class="bi bi-clipboard2-pulse"></i>
                                    </div>
                                    <div class="fw-semibold text-dark">Belum ada data pemeriksaan balita</div>
                                    <div class="small">Mulai catat pemeriksaan pertama untuk melihat grafik dan status gizi di sini.</div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pemeriksaanTerbaru as $row): ?>
                                <tr>
                                    <td><div class="fw-semibold text-dark"><?= date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) ?></div></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge rounded-3 p-2 <?= ($row['jenis_kelamin'] === 'L') ? 'bg-info-subtle text-info' : 'bg-pink-subtle text-pink' ?>">
                                                <i class="fa-solid <?= ($row['jenis_kelamin'] === 'L') ? 'fa-mars' : 'fa-venus' ?>"></i>
                                            </span>
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_balita']) ?></div>
                                                <div class="small text-muted">NIK: <?= render_nik($row['nik_balita']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-pink-subtle text-pink rounded-pill px-2.5"><?= $row['usia_bulan'] ?> Bln</span></td>
                                    <td>
                                        <span class="fw-bold text-dark"><?= $row['berat_badan'] ?> kg</span> /
                                        <span class="text-muted"><?= $row['tinggi_badan'] ?> cm</span>
                                    </td>
                                    <td><?= badge_status_gizi($row['status_gizi']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= base_url('modules/balita/detail.php?id=' . $row['balita_id']) ?>" class="btn-icon-pill" title="Detail Balita">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Vertical Pink Dot-Timeline Agenda -->
    <div class="col-lg-4">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-heart-fill text-pink fs-5"></i>
                    <h5 class="card-title-modern">Timeline Kegiatan</h5>
                </div>
                <a href="<?= base_url('modules/kegiatan/index.php') ?>" class="small text-pink fw-bold">Kelola</a>
            </div>
            <div class="p-3 p-md-4">
                <?php if (empty($kegiatanMendatang)): ?>
                    <div class="text-center py-5 text-muted">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width:52px;height:52px;background:#fdf2f8;color:#ec4899;font-size:1.35rem;">
                            <i class="bi bi-calendar-plus"></i>
                        </div>
                        <div class="fw-semibold text-dark small">Belum ada jadwal kegiatan</div>
                        <a href="<?= base_url('modules/kegiatan/tambah.php') ?>" class="btn btn-sm btn-gradient-pink rounded-pill mt-2 px-3">
                            <i class="bi bi-plus-lg"></i> Buat Jadwal
                        </a>
                    </div>
                <?php else: ?>
                    <div class="pink-timeline">
                        <?php foreach ($kegiatanMendatang as $kegiatan): ?>
                            <div class="pink-timeline-item">
                                <span class="pink-timeline-dot"></span>
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h6 class="fw-bold text-dark mb-0 small"><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></h6>
                                    <?= badge_status_kegiatan($kegiatan['status_kegiatan']) ?>
                                </div>
                                <div class="small text-muted mb-2" style="font-size:0.78rem;">
                                    <i class="bi bi-geo-alt-fill text-pink me-1"></i> <?= htmlspecialchars($kegiatan['lokasi']) ?>
                                </div>
                                <div class="d-flex align-items-center justify-content-between text-secondary border-top border-pink-subtle pt-2 mt-1" style="font-size:0.75rem;">
                                    <span><i class="bi bi-calendar3 me-1 text-pink"></i> <?= tgl_indo($kegiatan['tanggal_kegiatan']) ?></span>
                                    <span class="fw-semibold"><?= substr($kegiatan['waktu_mulai'], 0, 5) ?> WIB</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts = "
<script>
document.addEventListener('DOMContentLoaded', function () {
    setInterval(function () {
        const el = document.getElementById('liveClockWidget');
        if (el) {
            el.textContent = new Date().toLocaleTimeString('id-ID') + ' WIB';
        }
    }, 1000);

    // 1. Growth Chart with Smooth Rose-Pink Gradient Fill
    const ctxGrowth = document.getElementById('growthChart');
    if (ctxGrowth) {
        const gCtx = ctxGrowth.getContext('2d');
        const pinkGrad = gCtx.createLinearGradient(0, 0, 0, 280);
        pinkGrad.addColorStop(0, 'rgba(236, 72, 153, 0.28)');
        pinkGrad.addColorStop(1, 'rgba(236, 72, 153, 0.01)');

        new Chart(ctxGrowth, {
            type: 'line',
            data: {
                labels: " . json_encode(!empty($tumbuhLabels) ? $tumbuhLabels : ['Belum Ada Data']) . ",
                datasets: [
                    {
                        label: 'Tinggi Badan Rata-Rata (cm)',
                        data: " . json_encode(!empty($tumbuhTB) ? $tumbuhTB : [0]) . ",
                        borderColor: '#a855f7',
                        backgroundColor: 'rgba(168, 85, 247, 0.12)',
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#a855f7',
                        pointBorderWidth: 2.5,
                        tension: 0.4,
                        fill: false,
                        yAxisID: 'y1'
                    },
                    {
                        label: 'Berat Badan Rata-Rata (kg)',
                        data: " . json_encode(!empty($tumbuhBB) ? $tumbuhBB : [0]) . ",
                        borderColor: '#ec4899',
                        backgroundColor: pinkGrad,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ec4899',
                        pointBorderWidth: 2.5,
                        tension: 0.4,
                        fill: true,
                        yAxisID: 'y'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y:  { type: 'linear', position: 'left', title: { display: true, text: 'Berat Badan (kg)' }, grid: { color: '#fdf2f8' } },
                    y1: { type: 'linear', position: 'right', title: { display: true, text: 'Tinggi Badan (cm)' }, grid: { drawOnChartArea: false } },
                    x:  { grid: { color: '#fdf2f8' } }
                },
                plugins: { legend: { position: 'top' } }
            }
        });
    }

    // 2. Nutrition Donut Chart
    const ctxNutrition = document.getElementById('nutritionDonutChart');
    if (ctxNutrition) {
        const donutTotal = " . $totalGiziAll . ";
        new Chart(ctxNutrition, {
            type: 'doughnut',
            data: {
                labels: donutTotal > 0 ? ['Gizi Baik (Normal)', 'Berisiko Stunting', 'Gizi Kurang', 'Gizi Lebih'] : ['Belum Ada Data'],
                datasets: [{
                    data: donutTotal > 0 ? [" . $cntNormal . ", " . $cntStunting . ", " . $cntKurang . ", " . $cntLebih . "] : [1],
                    backgroundColor: donutTotal > 0 ? ['#10b981', '#f43f5e', '#f59e0b', '#a855f7'] : ['#fce7f3'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                cutout: '76%'
            }
        });
    }

    // 3. Visit Count Bar Chart with Rose-Lavender Gradient Bars
    const ctxVisit = document.getElementById('visitBarChart');
    if (ctxVisit) {
        const vCtx = ctxVisit.getContext('2d');
        const barGrad = vCtx.createLinearGradient(0, 0, 0, 220);
        barGrad.addColorStop(0, '#ec4899');
        barGrad.addColorStop(1, '#c084fc');

        new Chart(ctxVisit, {
            type: 'bar',
            data: {
                labels: " . json_encode($chartKunjunganLabels) . ",
                datasets: [{
                    label: 'Jumlah Kunjungan Pemeriksaan',
                    data: " . json_encode($chartKunjunganValues) . ",
                    backgroundColor: barGrad,
                    hoverBackgroundColor: '#db2777',
                    borderRadius: 14,
                    maxBarThickness: 44
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#fdf2f8' } },
                    x: { grid: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
";

require_once __DIR__ . '/../../layouts/footer.php';
?>
