<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/balita/detail.php
 * Detail Profil, Riwayat Pemeriksaan, Grafik Tumbuh Kembang & Imunisasi Balita
 */
$pageTitle = 'Detail & Buku Tumbuh Kembang Balita';
$activeMenu = 'balita';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
$id = (int)($_GET['id'] ?? 0);

// Ambil data balita
$stmt = $db->prepare("SELECT * FROM balita WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$balita = $stmt->fetch();

if (!$balita) {
    set_flash('danger', 'Data balita tidak ditemukan!');
    header('Location: ' . base_url('modules/balita/index.php'));
    exit;
}

// Riwayat Pemeriksaan Balita
$stmtPeriksa = $db->prepare("
    SELECT pb.*, k.nama_kader 
    FROM pemeriksaan_balita pb 
    LEFT JOIN kader k ON pb.kader_id = k.id 
    WHERE pb.balita_id = :id 
    ORDER BY pb.tanggal_pemeriksaan ASC
");
$stmtPeriksa->execute([':id' => $id]);
$riwayatPeriksa = $stmtPeriksa->fetchAll();

// Riwayat Imunisasi Balita
$stmtImunisasi = $db->prepare("
    SELECT i.*, k.nama_kader 
    FROM imunisasi i 
    LEFT JOIN kader k ON i.kader_id = k.id 
    WHERE i.balita_id = :id 
    ORDER BY i.tanggal_pemberian ASC
");
$stmtImunisasi->execute([':id' => $id]);
$riwayatImunisasi = $stmtImunisasi->fetchAll();

// Data untuk Grafik Tumbuh Kembang Individu
$chartDates = [];
$chartBB = [];
$chartTB = [];
$chartLK = [];

foreach ($riwayatPeriksa as $p) {
    $chartDates[] = date('d M Y', strtotime($p['tanggal_pemeriksaan'])) . " ({$p['usia_bulan']} bln)";
    $chartBB[] = (float)$p['berat_badan'];
    $chartTB[] = (float)$p['tinggi_badan'];
    $chartLK[] = (float)($p['lingkar_kepala'] ?? 0);
}
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= base_url('modules/balita/index.php') ?>">Data Balita</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($balita['nama_balita']) ?></li>
            </ol>
        </nav>
        <h3 class="fw-bold text-dark mb-0">Buku Pantau KMS Balita</h3>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php
            $waMsgBalita = "Assalamu'alaikum Ibu {$balita['nama_ibu']}, kami dari " . get_setting('nama_posyandu', 'Posyandu Desa Sanglar') . " mengingatkan jadwal penimbangan & pemantauan tumbuh kembang ananda {$balita['nama_balita']}. Jangan lupa membawa Buku KIA ya Ibu. Terima kasih.";
            $waUrlBalita = !empty($balita['no_telp_ortu']) ? wa_link($balita['no_telp_ortu'], $waMsgBalita) : '';
        ?>
        <?php if (!empty($waUrlBalita)): ?>
            <a href="<?= htmlspecialchars($waUrlBalita) ?>" target="_blank" class="btn btn-success text-white rounded-3 shadow-sm">
                <i class="bi bi-whatsapp me-1"></i> Pengingat WA
            </a>
        <?php endif; ?>
        <a href="<?= base_url('modules/pemeriksaan/tambah.php?balita_id=' . $balita['id']) ?>" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Periksa Balita Ini
        </a>
        <a href="<?= base_url('modules/imunisasi/tambah.php?balita_id=' . $balita['id']) ?>" class="btn btn-outline-info rounded-3">
            <i class="fa-solid fa-syringe me-1"></i> Beri Imunisasi
        </a>
        <button onclick="window.print()" class="btn btn-light border rounded-3">
            <i class="bi bi-printer me-1"></i> Cetak KMS
        </button>
    </div>
</div>

<!-- Profil Balita Card -->
<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card-modern p-4 text-center h-100">
            <div class="user-avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem; background: <?= ($balita['jenis_kelamin'] === 'L') ? '#e0f2fe' : '#ffe4e6' ?>; color: <?= ($balita['jenis_kelamin'] === 'L') ? '#0284c7' : '#e11d48' ?>;">
                <i class="fa-solid <?= ($balita['jenis_kelamin'] === 'L') ? 'fa-baby' : 'fa-child-dress' ?>"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1"><?= htmlspecialchars($balita['nama_balita']) ?></h4>
            <div class="text-muted small font-monospace mb-2">NIK: <?= htmlspecialchars($balita['nik']) ?></div>
            
            <div class="d-flex justify-content-center gap-2 mb-3">
                <?php if ($balita['jenis_kelamin'] === 'L'): ?>
                    <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-1.5 rounded-pill">
                        <i class="fa-solid fa-mars me-1"></i> Laki-laki
                    </span>
                <?php else: ?>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1.5 rounded-pill">
                        <i class="fa-solid fa-venus me-1"></i> Perempuan
                    </span>
                <?php endif; ?>

                <span class="badge <?= ($balita['status_aktif'] == 1) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> px-3 py-1.5 rounded-pill">
                    <?= ($balita['status_aktif'] == 1) ? 'Aktif' : 'Nonaktif' ?>
                </span>
            </div>

            <div class="border-top pt-3 text-start small">
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Usia Saat Ini:</span>
                    <span class="fw-bold text-dark"><?= format_usia_lengkap($balita['tanggal_lahir']) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">TTL:</span>
                    <span class="fw-medium text-dark"><?= htmlspecialchars($balita['tempat_lahir']) ?>, <?= tgl_indo($balita['tanggal_lahir']) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">BB / TB Lahir:</span>
                    <span class="fw-medium text-dark"><?= $balita['bb_lahir'] ?> kg / <?= $balita['tb_lahir'] ?> cm</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">LK Lahir:</span>
                    <span class="fw-medium text-dark"><?= $balita['lingkar_kepala_lahir'] ?> cm</span>
                </div>
                <div class="d-flex justify-content-between py-1.5 border-bottom">
                    <span class="text-muted">Golongan Darah:</span>
                    <span class="fw-medium text-dark"><?= $balita['golongan_darah'] ?></span>
                </div>
                <div class="d-flex justify-content-between py-1.5">
                    <span class="text-muted">Terdaftar Sejak:</span>
                    <span class="fw-medium text-dark"><?= tgl_indo($balita['tanggal_daftar']) ?></span>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top text-start small">
                <h6 class="fw-bold text-dark mb-2"><i class="bi bi-people-fill text-primary me-1"></i> Orang Tua & Kontak</h6>
                <div><strong>Ibu:</strong> <?= htmlspecialchars($balita['nama_ibu']) ?></div>
                <div><strong>Ayah:</strong> <?= htmlspecialchars($balita['nama_ayah'] ?: '-') ?></div>
                <div class="mt-1">
                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $balita['no_telp_ortu'])) ?>" target="_blank" class="btn btn-sm btn-outline-success w-100 mt-2">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Ortu (<?= htmlspecialchars($balita['no_telp_ortu']) ?>)
                    </a>
                </div>
                <div class="mt-2 text-muted"><strong>Alamat:</strong> <?= htmlspecialchars($balita['alamat']) ?></div>
            </div>
        </div>
    </div>

    <!-- Grafik Perkembangan Balita (KMS Line Chart) -->
    <div class="col-lg-8">
        <div class="card-modern p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="card-title-modern">Grafik Pertumbuhan KMS Individu</h5>
                    <div class="small text-muted">Pantauan kenaikan Berat Badan (kg) dan Tinggi Badan (cm) berkala</div>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill">
                    <i class="bi bi-check-all me-1"></i> Data Realtime
                </span>
            </div>
            
            <?php if (empty($riwayatPeriksa)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-graph-up fs-1 d-block mb-2 text-secondary"></i>
                    Belum ada data pemeriksaan untuk balita ini. Klik tombol <strong>Periksa Balita Ini</strong> untuk mencatat penimbangan pertama.
                </div>
            <?php else: ?>
                <div style="height: 330px;">
                    <canvas id="individualGrowthChart"></canvas>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tabs Riwayat Pemeriksaan & Imunisasi -->
<div class="card-modern mb-4">
    <div class="card-header-modern p-0">
        <ul class="nav nav-tabs border-bottom-0 px-3 pt-2" id="detailTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold py-3 px-4 border-0 border-bottom border-3 border-success" id="pemeriksaan-tab" data-bs-toggle="tab" data-bs-target="#pemeriksaanPane" type="button" role="tab">
                    <i class="fa-solid fa-stethoscope me-1 text-success"></i> Riwayat Pemeriksaan (<?= count($riwayatPeriksa) ?>)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold py-3 px-4 border-0" id="imunisasi-tab" data-bs-toggle="tab" data-bs-target="#imunisasiPane" type="button" role="tab">
                    <i class="fa-solid fa-syringe me-1 text-info"></i> Riwayat Imunisasi (<?= count($riwayatImunisasi) ?>)
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content p-3 p-md-4" id="detailTabsContent">
        <!-- Tab 1: Pemeriksaan -->
        <div class="tab-pane fade show active" id="pemeriksaanPane" role="tabpanel">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tgl Periksa</th>
                            <th>Usia</th>
                            <th>BB</th>
                            <th>TB</th>
                            <th>LK</th>
                            <th>LiLA</th>
                            <th>Status Gizi</th>
                            <th>Vit A / Obat Cacing</th>
                            <th>Kader / Petugas</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayatPeriksa)): ?>
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">Belum ada riwayat penimbangan / pemeriksaan.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayatPeriksa as $rp): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= tgl_indo($rp['tanggal_pemeriksaan']) ?></td>
                                    <td><span class="badge bg-light text-dark"><?= $rp['usia_bulan'] ?> Bulan</span></td>
                                    <td><strong class="text-success"><?= $rp['berat_badan'] ?> kg</strong></td>
                                    <td><strong class="text-primary"><?= $rp['tinggi_badan'] ?> cm</strong></td>
                                    <td><?= $rp['lingkar_kepala'] ? $rp['lingkar_kepala'] . ' cm' : '-' ?></td>
                                    <td><?= $rp['lingkar_lengan'] ? $rp['lingkar_lengan'] . ' cm' : '-' ?></td>
                                    <td><?= badge_status_gizi($rp['status_gizi']) ?></td>
                                    <td>
                                        <?php if ($rp['vitamin_a'] === 'Ya'): ?>
                                            <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1 me-1">Vit A</span>
                                        <?php endif; ?>
                                        <?php if ($rp['obat_cacing'] === 'Ya'): ?>
                                            <span class="badge bg-info-subtle text-info px-2 py-1">Cacing</span>
                                        <?php endif; ?>
                                        <?php if ($rp['vitamin_a'] !== 'Ya' && $rp['obat_cacing'] !== 'Ya'): ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($rp['nama_kader'] ?? 'Kader Posyandu') ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($rp['catatan'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 2: Imunisasi -->
        <div class="tab-pane fade" id="imunisasiPane" role="tabpanel">
            <div class="table-responsive">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Tgl Pemberian</th>
                            <th>Jenis Vaksin / Imunisasi</th>
                            <th>Dosis</th>
                            <th>Petugas / Bidan</th>
                            <th>Jadwal Berikutnya</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayatImunisasi)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada catatan imunisasi untuk balita ini.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($riwayatImunisasi as $im): ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= tgl_indo($im['tanggal_pemberian']) ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($im['jenis_imunisasi']) ?></div>
                                    </td>
                                    <td><?= htmlspecialchars($im['dosis']) ?></td>
                                    <td><?= htmlspecialchars($im['nama_petugas']) ?></td>
                                    <td>
                                        <?php if ($im['jadwal_berikutnya']): ?>
                                            <span class="badge bg-info-subtle text-info"><i class="bi bi-calendar-event me-1"></i> <?= tgl_indo($im['jadwal_berikutnya']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill">
                                            <i class="bi bi-check-circle me-1"></i> <?= htmlspecialchars($im['status_imunisasi']) ?>
                                        </span>
                                    </td>
                                    <td class="small text-muted"><?= htmlspecialchars($im['keterangan'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
// Inisialisasi Chart KMS Individu jika ada data
$extraScripts = "";
if (!empty($riwayatPeriksa)) {
    $extraScripts = "
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('individualGrowthChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: " . json_encode($chartDates) . ",
                    datasets: [
                        {
                            label: 'Tinggi Badan (cm)',
                            data: " . json_encode($chartTB) . ",
                            borderColor: '#0284c7',
                            backgroundColor: 'rgba(2, 132, 199, 0.1)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            yAxisID: 'y1'
                        },
                        {
                            label: 'Berat Badan (kg)',
                            data: " . json_encode($chartBB) . ",
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.2)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            fill: true,
                            yAxisID: 'y'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: { display: true, text: 'Berat Badan (kg)' }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: { display: true, text: 'Tinggi Badan (cm)' },
                            grid: { drawOnChartArea: false }
                        }
                    }
                }
            });
        }
    });
    </script>
    ";
}

require_once __DIR__ . '/../../layouts/footer.php';
?>
