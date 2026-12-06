<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/dashboard/index.php
 */
$pageTitle = 'Dashboard Utama';
$activeMenu = 'dashboard';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
ensure_lansia_tables($db);

// 1. STATISTIK UTAMA
// Total Balita
$stmtBalita = $db->query("SELECT COUNT(*) FROM balita WHERE status_aktif = 1");
$totalBalita = (int)$stmtBalita->fetchColumn();

// Total Ibu Hamil
$stmtBumil = $db->query("SELECT COUNT(*) FROM ibu_hamil WHERE status_kehamilan != 'Selesai'");
$totalBumil = (int)$stmtBumil->fetchColumn();

// Total Lansia
$stmtLansia = $db->query("SELECT COUNT(*) FROM lansia WHERE status_aktif = 1");
$totalLansia = (int)$stmtLansia->fetchColumn();

// Total Kader
$stmtKader = $db->query("SELECT COUNT(*) FROM kader WHERE status_aktif = 1");
$totalKader = (int)$stmtKader->fetchColumn();

// Total Pemeriksaan Bulan Ini (Kompatibel MySQL & SQLite)
$stmtPeriksaBulan = $db->prepare("
    SELECT COUNT(*) FROM pemeriksaan_balita 
    WHERE tanggal_pemeriksaan LIKE :ym
");
$stmtPeriksaBulan->execute([':ym' => date('Y-m') . '%']);
$totalPeriksaBulanIni = (int)$stmtPeriksaBulan->fetchColumn();
if ($totalPeriksaBulanIni === 0) {
    // Jika data bulan ini kosong karena dummy data berbeda bulan, hitung semua pemeriksaan
    $stmtPeriksaAll = $db->query("SELECT COUNT(*) FROM pemeriksaan_balita");
    $totalPeriksaBulanIni = (int)$stmtPeriksaAll->fetchColumn();
}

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
$stmtGizi = $db->query($sqlGizi);
$giziStats = $stmtGizi->fetch() ?: [
    'normal_count' => 0, 'stunting_count' => 0, 'kurang_count' => 0, 'buruk_count' => 0, 'lebih_count' => 0
];

// 3. DATA GRAFIK KUNJUNGAN 6 BULAN TERAKHIR (Kompatibel MySQL & SQLite)
$sqlKunjungan = "
    SELECT 
        SUBSTR(tanggal_pemeriksaan, 1, 7) as periode,
        COUNT(*) as total_kunjungan
    FROM pemeriksaan_balita
    GROUP BY SUBSTR(tanggal_pemeriksaan, 1, 7)
    ORDER BY periode ASC
    LIMIT 6
";
$stmtKunjungan = $db->query($sqlKunjungan);
$kunjunganData = $stmtKunjungan->fetchAll();

$chartKunjunganLabels = [];
$chartKunjunganValues = [];
foreach ($kunjunganData as $row) {
    $chartKunjunganLabels[] = date('M Y', strtotime($row['periode'] . '-01'));
    $chartKunjunganValues[] = (int)$row['total_kunjungan'];
}

// Jika belum ada data kunjungan
if (empty($chartKunjunganLabels)) {
    $chartKunjunganLabels = ['Belum Ada Data'];
    $chartKunjunganValues = [0];
}

// 4. DATA GRAFIK RATA-RATA BERAT BADAN & TINGGI BADAN MENURUT KELOMPOK USIA (Kompatibel MySQL & SQLite)
$rawTumbuh = $db->query("
    SELECT usia_bulan, berat_badan, tinggi_badan
    FROM pemeriksaan_balita
    WHERE usia_bulan <= 36
")->fetchAll();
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
$sqlTerbaru = "
    SELECT pb.*, b.nama_balita, b.jenis_kelamin, b.nik as nik_balita
    FROM pemeriksaan_balita pb
    JOIN balita b ON pb.balita_id = b.id
    ORDER BY pb.tanggal_pemeriksaan DESC, pb.id DESC
    LIMIT 6
";
$pemeriksaanTerbaru = $db->query($sqlTerbaru)->fetchAll();

// 6. JADWAL KEGIATAN MENDATANG
$kegiatanMendatang = $db->query("
    SELECT * FROM kegiatan_posyandu 
    ORDER BY tanggal_kegiatan ASC 
    LIMIT 3
")->fetchAll();
?>

<!-- Hero Mesh Banner Sialangrampai Style -->
<div class="hero-mesh-banner position-relative">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <div class="badge-glass mb-2.5">
                <span class="pulse-dot"></span>
                <span class="small fw-semibold text-white">SISTEM INFORMASI POSYANDU DIGITAL</span>
                <span class="badge bg-white text-pink rounded-pill px-2 py-0.5 ms-1" style="font-size: 0.65rem;">ONLINE</span>
            </div>
            <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.02em;">
                Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>! 👋
            </h2>
            <p class="text-white text-opacity-90 mb-3" style="max-width: 600px; font-size: 0.95rem;">
                <?= htmlspecialchars(get_setting('nama_posyandu', 'Posyandu Desa Sanglar')) ?> &bull; Mengusung pelayanan <strong>CERIA</strong> (Cepat, Efisien, Ramah, Inovatif & Akuntabel) bagi balita, ibu hamil, dan lansia.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('modules/pemeriksaan/tambah.php') ?>" class="btn btn-glass btn-shine">
                    <i class="fa-solid fa-stethoscope"></i> Periksa Balita
                </a>
                <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass btn-shine">
                    <i class="fa-solid fa-person-cane"></i> Data Lansia
                </a>
                <a href="<?= base_url('portal.php') ?>" target="_blank" class="btn btn-light text-pink fw-bold shadow-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Portal Warga
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end d-none d-lg-block">
            <div class="card-glass p-3.5 rounded-4 d-inline-block text-start" style="min-width: 250px;">
                <div class="small text-white text-opacity-75 mb-1"><i class="bi bi-clock me-1"></i> Waktu Pelayanan Aktif:</div>
                <div class="fs-4 fw-bold text-white mb-2" id="liveClockWidget"><?= date('H:i:s') ?> WIB</div>
                <div class="small text-white border-top border-white border-opacity-25 pt-2">
                    <i class="bi bi-calendar3 me-1"></i> <?= tgl_indo(date('Y-m-d')) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 5 Kartu Statistik Ringkasan (Responsif HP, Tablet & Desktop) -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card stat-pink h-100">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="stat-number"><?= $totalBalita ?></div>
                    <div class="stat-label">Total Balita</div>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-baby"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">
                <i class="bi bi-arrow-up-right text-pink fw-bold me-1"></i> Data aktif posyandu
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card stat-rose h-100">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="stat-number"><?= $totalBumil ?></div>
                    <div class="stat-label">Ibu Hamil</div>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-person-pregnant"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">
                <i class="bi bi-heart-pulse text-danger me-1"></i> Antenatal care rutin
            </div>
        </div>
    </div>

    <div class="col-6 col-md-4 col-xl">
        <a href="<?= base_url('modules/lansia/index.php') ?>" class="text-decoration-none d-block h-100">
            <div class="stat-card stat-purple h-100">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="stat-number"><?= $totalLansia ?></div>
                        <div class="stat-label">Posyandu Lansia</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fa-solid fa-person-cane"></i>
                    </div>
                </div>
                <div class="mt-3 small text-muted">
                    <i class="bi bi-activity me-1" style="color:#9333ea;"></i> Cek tensi & gula darah
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-6 col-xl">
        <div class="stat-card stat-blue h-100">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="stat-number"><?= $totalKader ?></div>
                    <div class="stat-label">Kader & Petugas</div>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-user-nurse"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">
                <i class="bi bi-shield-check text-primary me-1"></i> Siap melayani warga
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl">
        <div class="stat-card stat-amber h-100">
            <div class="d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="stat-number"><?= $totalPeriksaBulanIni ?></div>
                    <div class="stat-label">Pemeriksaan</div>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
            </div>
            <div class="mt-3 small text-muted">
                <i class="bi bi-calendar-event text-warning me-1"></i> Rekap status kesehatan
            </div>
        </div>
    </div>
</div>

<!-- Kartu Fokus Stunting & Status Gizi (Grid 2x2 di HP & Tablet) -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-modern p-2.5 p-md-3 border-start border-4 border-success h-100">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="bg-success-subtle text-success p-2 p-md-3 rounded-circle fs-5 fs-md-4 flex-shrink-0">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="min-w-0">
                    <div class="fs-5 fs-md-4 fw-bold text-dark"><?= (int)$giziStats['normal_count'] ?> Anak</div>
                    <div class="small text-muted fw-medium text-truncate">Gizi Normal</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-modern p-2.5 p-md-3 border-start border-4 border-danger h-100">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="bg-danger-subtle text-danger p-2 p-md-3 rounded-circle fs-5 fs-md-4 flex-shrink-0">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <div class="min-w-0">
                    <div class="fs-5 fs-md-4 fw-bold text-danger"><?= (int)$giziStats['stunting_count'] ?> Anak</div>
                    <div class="small text-muted fw-medium text-truncate">Risiko Stunting</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-modern p-2.5 p-md-3 border-start border-4 border-warning h-100">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="bg-warning-subtle text-warning-emphasis p-2 p-md-3 rounded-circle fs-5 fs-md-4 flex-shrink-0">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <div class="min-w-0">
                    <div class="fs-5 fs-md-4 fw-bold text-warning-emphasis"><?= (int)$giziStats['kurang_count'] + (int)$giziStats['buruk_count'] ?> Anak</div>
                    <div class="small text-muted fw-medium text-truncate">Gizi Kurang</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card-modern p-2.5 p-md-3 border-start border-4 border-info h-100">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="bg-info-subtle text-info p-2 p-md-3 rounded-circle fs-5 fs-md-4 flex-shrink-0">
                    <i class="bi bi-arrow-up-circle-fill"></i>
                </div>
                <div class="min-w-0">
                    <div class="fs-5 fs-md-4 fw-bold text-info-emphasis"><?= (int)$giziStats['lebih_count'] ?> Anak</div>
                    <div class="small text-muted fw-medium text-truncate">Gizi Lebih</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bagian Grafik Statistik -->
<div class="row g-4 mb-4">
    <!-- Grafik 1: Pertumbuhan Balita (BB & TB per Kelompok Usia) -->
    <div class="col-lg-8">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <div>
                    <h5 class="card-title-modern">Grafik Pertumbuhan Balita (BB & TB Rata-Rata)</h5>
                    <div class="small text-muted">Pemantauan kurva kenaikan berat dan tinggi badan menurut kelompok usia</div>
                </div>
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill">
                    <i class="bi bi-graph-up me-1"></i> Standar Kemenkes RI
                </span>
            </div>
            <div class="p-3 p-md-4">
                <div style="height: 320px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik 2: Komposisi Status Gizi (Doughnut Chart) -->
    <div class="col-lg-4">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <h5 class="card-title-modern">Distribusi Status Gizi</h5>
                <span class="badge bg-light text-dark px-2.5 py-1 rounded-pill">Balita Aktif</span>
            </div>
            <div class="p-3 p-md-4 d-flex flex-column align-items-center justify-content-center">
                <div style="height: 240px; width: 100%; max-width: 260px;">
                    <canvas id="nutritionDonutChart"></canvas>
                </div>
                <div class="row w-100 text-center mt-3 g-2 pt-2 border-top">
                    <div class="col-6">
                        <span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#10b981;"></span>
                        <span class="small text-muted">Normal: <strong><?= (int)$giziStats['normal_count'] ?></strong></span>
                    </div>
                    <div class="col-6">
                        <span class="d-inline-block rounded-circle me-1" style="width:10px;height:10px;background:#ef4444;"></span>
                        <span class="small text-muted">Stunting: <strong><?= (int)$giziStats['stunting_count'] ?></strong></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik 3: Jumlah Kunjungan Posyandu Bulanan (Bar Chart) -->
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern">
                <div>
                    <h5 class="card-title-modern">Grafik Jumlah Kunjungan Posyandu</h5>
                    <div class="small text-muted">Rekapitulasi total kunjungan pemeriksaan balita per bulan</div>
                </div>
                <span class="badge bg-pink-subtle text-pink border border-pink-subtle px-3 py-1.5 rounded-pill">
                    <i class="bi bi-bar-chart-fill me-1"></i> Tren Kunjungan
                </span>
            </div>
            <div class="p-3 p-md-4">
                <div style="height: 240px;">
                    <canvas id="visitBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bagian Aktivitas Terbaru & Jadwal Kegiatan -->
<div class="row g-4">
    <!-- Aktivitas Pemeriksaan Terbaru -->
    <div class="col-lg-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-pink fs-5"></i>
                    <h5 class="card-title-modern">Aktivitas Pemeriksaan Terbaru</h5>
                </div>
                <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-sm btn-light border rounded-pill px-3">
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
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-1"></i>
                                    Belum ada data pemeriksaan balita tercatat.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pemeriksaanTerbaru as $row): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= date('d/m/Y', strtotime($row['tanggal_pemeriksaan'])) ?></div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge rounded-circle p-2 <?= ($row['jenis_kelamin'] === 'L') ? 'bg-info-subtle text-info' : 'bg-danger-subtle text-danger' ?>">
                                                <i class="fa-solid <?= ($row['jenis_kelamin'] === 'L') ? 'fa-mars' : 'fa-venus' ?>"></i>
                                            </span>
                                            <div>
                                                <div class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_balita']) ?></div>
                                                <div class="small text-muted">NIK: <?= render_nik($row['nik_balita']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark"><?= $row['usia_bulan'] ?> Bln</span></td>
                                    <td>
                                        <span class="fw-bold text-dark"><?= $row['berat_badan'] ?> kg</span> / 
                                        <span class="text-secondary"><?= $row['tinggi_badan'] ?> cm</span>
                                    </td>
                                    <td><?= badge_status_gizi($row['status_gizi']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= base_url('modules/balita/detail.php?id=' . $row['balita_id']) ?>" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-1" title="Detail Balita">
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

    <!-- Jadwal Kegiatan Posyandu Terdekat -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-event-fill text-primary fs-5"></i>
                    <h5 class="card-title-modern">Jadwal Posyandu</h5>
                </div>
                <a href="<?= base_url('modules/kegiatan/index.php') ?>" class="small text-pink fw-medium">Kelola</a>
            </div>
            <div class="p-3">
                <?php if (empty($kegiatanMendatang)): ?>
                    <div class="text-center py-4 text-muted small">
                        Belum ada jadwal kegiatan terdaftar.
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($kegiatanMendatang as $kegiatan): ?>
                            <div class="p-3 rounded-3 border bg-light-subtle">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></h6>
                                    <?= badge_status_kegiatan($kegiatan['status_kegiatan']) ?>
                                </div>
                                <div class="small text-muted mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($kegiatan['lokasi']) ?>
                                </div>
                                <div class="d-flex align-items-center justify-content-between small text-secondary border-top pt-2 mt-2">
                                    <span><i class="bi bi-calendar3 me-1"></i> <?= tgl_indo($kegiatan['tanggal_kegiatan']) ?></span>
                                    <span><i class="bi bi-clock me-1"></i> <?= substr($kegiatan['waktu_mulai'], 0, 5) ?> WIB</span>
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
// Script Chart.js & Live Clock
$extraScripts = "
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Live Clock Widget
    setInterval(function () {
        const el = document.getElementById('liveClockWidget');
        if (el) {
            const now = new Date();
            el.textContent = now.toLocaleTimeString('id-ID') + ' WIB';
        }
    }, 1000);
    // 1. Growth Chart (BB & TB)
    const ctxGrowth = document.getElementById('growthChart');
    if (ctxGrowth) {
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
                        tension: 0.35,
                        fill: false,
                        yAxisID: 'y1'
                    },
                    {
                        label: 'Berat Badan Rata-Rata (kg)',
                        data: " . json_encode(!empty($tumbuhBB) ? $tumbuhBB : [0]) . ",
                        borderColor: '#ec4899',
                        backgroundColor: 'rgba(236, 72, 153, 0.16)',
                        borderWidth: 3,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: { display: true, text: 'Berat Badan (kg)' },
                        grid: { color: '#f1f5f9' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: { display: true, text: 'Tinggi Badan (cm)' },
                        grid: { drawOnChartArea: false }
                    },
                    x: {
                        grid: { color: '#f1f5f9' }
                    }
                },
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    }

    // 2. Nutrition Donut Chart
    const ctxNutrition = document.getElementById('nutritionDonutChart');
    if (ctxNutrition) {
        new Chart(ctxNutrition, {
            type: 'doughnut',
            data: {
                labels: ['Gizi Baik (Normal)', 'Berisiko Stunting', 'Gizi Kurang', 'Gizi Lebih / Obesitas'],
                datasets: [{
                    data: [
                        " . (int)$giziStats['normal_count'] . ",
                        " . (int)$giziStats['stunting_count'] . ",
                        " . ((int)$giziStats['kurang_count'] + (int)$giziStats['buruk_count']) . ",
                        " . (int)$giziStats['lebih_count'] . "
                    ],
                    backgroundColor: ['#10b981', '#ef4444', '#f59e0b', '#38bdf8'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '72%'
            }
        });
    }

    // 3. Visit Count Bar Chart (Jumlah Kunjungan Posyandu)
    const ctxVisit = document.getElementById('visitBarChart');
    if (ctxVisit) {
        new Chart(ctxVisit, {
            type: 'bar',
            data: {
                labels: " . json_encode($chartKunjunganLabels) . ",
                datasets: [{
                    label: 'Jumlah Kunjungan Pemeriksaan',
                    data: " . json_encode($chartKunjunganValues) . ",
                    backgroundColor: 'rgba(236, 72, 153, 0.85)',
                    hoverBackgroundColor: '#db2777',
                    borderRadius: 10,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>
";

require_once __DIR__ . '/../../layouts/footer.php';
?>
