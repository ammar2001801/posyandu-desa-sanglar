<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/pemeriksaan/index.php
 * Pencatatan & Riwayat Pemeriksaan Balita
 */
$pageTitle = 'Pemeriksaan Kesehatan Balita';
$activeMenu = 'pemeriksaan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();

// Filter & Pencarian
$search = clean($_GET['search'] ?? '');
$filter_gizi = clean($_GET['status_gizi'] ?? '');
$filter_bulan = clean($_GET['bulan'] ?? '');
$filter_tahun = clean($_GET['tahun'] ?? date('Y'));

$sql = "
    SELECT pb.*, b.nama_balita, b.nik as nik_balita, b.jenis_kelamin, b.tanggal_lahir, k.nama_kader
    FROM pemeriksaan_balita pb
    JOIN balita b ON pb.balita_id = b.id
    LEFT JOIN kader k ON pb.kader_id = k.id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.nama_balita LIKE :s1 OR b.nik LIKE :s2)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
}

if (!empty($filter_gizi)) {
    $sql .= " AND pb.status_gizi = :status_gizi";
    $params[':status_gizi'] = $filter_gizi;
}

if (!empty($filter_bulan)) {
    $sql .= " AND SUBSTR(pb.tanggal_pemeriksaan, 6, 2) = :bulan";
    $params[':bulan'] = str_pad((string)(int)$filter_bulan, 2, '0', STR_PAD_LEFT);
}

if (!empty($filter_tahun)) {
    $sql .= " AND SUBSTR(pb.tanggal_pemeriksaan, 1, 4) = :tahun";
    $params[':tahun'] = (string)(int)$filter_tahun;
}

$sql .= " ORDER BY pb.tanggal_pemeriksaan DESC, pb.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$pemeriksaanList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Pemeriksaan Rutin & Tumbuh Kembang</h3>
        <p class="text-muted mb-0">Catatan penimbangan berat badan, tinggi badan, lingkar kepala, dan status gizi anak.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/pemeriksaan/tambah.php') ?>" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-plus-circle-fill me-1"></i> Catat Pemeriksaan Baru
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-icon-group">
                <i class="bi bi-search field-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama balita / NIK..." value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="input-icon-group">
                <i class="bi bi-heart-pulse field-icon"></i>
                <select name="status_gizi" class="form-select">
                    <option value="">Semua Status Gizi</option>
                    <option value="Gizi Baik (Normal)" <?= ($filter_gizi === 'Gizi Baik (Normal)') ? 'selected' : '' ?>>Gizi Baik (Normal)</option>
                    <option value="Berisiko Stunting" <?= ($filter_gizi === 'Berisiko Stunting') ? 'selected' : '' ?>>Berisiko Stunting</option>
                    <option value="Gizi Kurang" <?= ($filter_gizi === 'Gizi Kurang') ? 'selected' : '' ?>>Gizi Kurang</option>
                    <option value="Gizi Buruk" <?= ($filter_gizi === 'Gizi Buruk') ? 'selected' : '' ?>>Gizi Buruk</option>
                    <option value="Gizi Lebih" <?= ($filter_gizi === 'Gizi Lebih') ? 'selected' : '' ?>>Gizi Lebih</option>
                    <option value="Obesitas" <?= ($filter_gizi === 'Obesitas') ? 'selected' : '' ?>>Obesitas</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="input-icon-group">
                <i class="bi bi-calendar3 field-icon"></i>
                <select name="bulan" class="form-select">
                    <option value="">Semua Bulan</option>
                    <?php for ($m = 1; $m <= 12; $m++): ?>
                        <option value="<?= $m ?>" <?= ($filter_bulan == $m) ? 'selected' : '' ?>>
                            <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>
        <div class="col-md-1">
            <select name="tahun" class="form-select">
                <option value="">Semua</option>
                <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                    <option value="<?= $y ?>" <?= ($filter_tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
            <?php if (!empty($search) || !empty($filter_gizi) || !empty($filter_bulan)): ?>
                <a href="<?= base_url('modules/pemeriksaan/index.php') ?>" class="btn btn-glass-dark" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <span class="fw-semibold text-secondary">Total <strong><?= count($pemeriksaanList) ?></strong> pemeriksaan tercatat</span>
    </div>
    <div class="table-responsive">
        <table class="table-modern" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Tgl Periksa</th>
                    <th>Nama Balita & NIK</th>
                    <th>Usia</th>
                    <th>BB / TB</th>
                    <th>LK / LiLA</th>
                    <th>Status Gizi</th>
                    <th>Vit A & Obat</th>
                    <th>Petugas</th>
                    <th class="text-end" style="min-width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pemeriksaanList)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bi bi-clipboard2-x fs-2 d-block mb-2 text-secondary"></i>
                            Tidak ada data pemeriksaan yang ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($pemeriksaanList as $p): ?>
                        <tr>
                            <td class="text-center fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= tgl_indo($p['tanggal_pemeriksaan']) ?></div>
                            </td>
                            <td>
                                <a href="<?= base_url('modules/balita/detail.php?id=' . $p['balita_id']) ?>" class="fw-bold text-dark text-decoration-none hover-primary">
                                    <?= htmlspecialchars($p['nama_balita']) ?>
                                </a>
                                <div class="small text-muted font-monospace">NIK: <?= htmlspecialchars($p['nik_balita']) ?></div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark"><?= $p['usia_bulan'] ?> Bulan</span>
                            </td>
                            <td>
                                <span class="fw-bold text-success"><?= $p['berat_badan'] ?> kg</span> / 
                                <span class="fw-medium text-primary"><?= $p['tinggi_badan'] ?> cm</span>
                            </td>
                            <td>
                                <div class="small">LK: <?= $p['lingkar_kepala'] ? $p['lingkar_kepala'] . ' cm' : '-' ?></div>
                                <div class="small">LiLA: <?= $p['lingkar_lengan'] ? $p['lingkar_lengan'] . ' cm' : '-' ?></div>
                            </td>
                            <td><?= badge_status_gizi($p['status_gizi']) ?></td>
                            <td>
                                <?php if ($p['vitamin_a'] === 'Ya'): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis me-1">Vit A</span>
                                <?php endif; ?>
                                <?php if ($p['obat_cacing'] === 'Ya'): ?>
                                    <span class="badge bg-info-subtle text-info">Cacing</span>
                                <?php endif; ?>
                                <?php if ($p['vitamin_a'] !== 'Ya' && $p['obat_cacing'] !== 'Ya'): ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= htmlspecialchars($p['nama_kader'] ?? 'Kader Posyandu') ?></td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('modules/balita/detail.php?id=' . $p['balita_id']) ?>" class="btn btn-outline-success" title="Grafik KMS">
                                        <i class="bi bi-graph-up"></i>
                                    </a>
                                    <a href="<?= base_url('modules/pemeriksaan/edit.php?id=' . $p['id']) ?>" class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/pemeriksaan/hapus.php?id=' . $p['id']) ?>', 'Pemeriksaan <?= addslashes($p['nama_balita']) ?>')" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
