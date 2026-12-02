<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/balita/index.php
 * Manajemen Data Balita
 */
$pageTitle = 'Manajemen Data Balita';
$activeMenu = 'balita';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();

// Filter & Pencarian
$search = clean($_GET['search'] ?? '');
$filter_jk = clean($_GET['jk'] ?? '');
$filter_status = clean($_GET['status'] ?? '1');

$sql = "SELECT b.*, 
        (SELECT status_gizi FROM pemeriksaan_balita pb WHERE pb.balita_id = b.id ORDER BY tanggal_pemeriksaan DESC LIMIT 1) as status_gizi_terakhir,
        (SELECT berat_badan FROM pemeriksaan_balita pb WHERE pb.balita_id = b.id ORDER BY tanggal_pemeriksaan DESC LIMIT 1) as bb_terakhir,
        (SELECT tinggi_badan FROM pemeriksaan_balita pb WHERE pb.balita_id = b.id ORDER BY tanggal_pemeriksaan DESC LIMIT 1) as tb_terakhir
        FROM balita b WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.nama_balita LIKE :s1 OR b.nik LIKE :s2 OR b.nama_ibu LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

if (!empty($filter_jk)) {
    $sql .= " AND b.jenis_kelamin = :jk";
    $params[':jk'] = $filter_jk;
}

if ($filter_status !== '') {
    $sql .= " AND b.status_aktif = :status";
    $params[':status'] = $filter_status;
}

$sql .= " ORDER BY b.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$balitaList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Data Balita Terdaftar</h3>
        <p class="text-muted mb-0">Kelola informasi identitas, data kelahiran, dan orang tua balita.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/balita/tambah.php') ?>" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Balita Baru
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-icon-group">
                <i class="bi bi-search field-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama balita, NIK, atau nama ibu..." value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="input-icon-group">
                <i class="bi bi-gender-ambiguous field-icon"></i>
                <select name="jk" class="form-select">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="L" <?= ($filter_jk === 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
                    <option value="P" <?= ($filter_jk === 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="input-icon-group">
                <i class="bi bi-check-circle field-icon"></i>
                <select name="status" class="form-select">
                    <option value="1" <?= ($filter_status === '1') ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= ($filter_status === '0') ? 'selected' : '' ?>>Nonaktif / Pindah</option>
                    <option value="" <?= ($filter_status === '') ? 'selected' : '' ?>>Semua Status</option>
                </select>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
            <?php if (!empty($search) || !empty($filter_jk) || $filter_status !== '1'): ?>
                <a href="<?= base_url('modules/balita/index.php') ?>" class="btn btn-glass-dark" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <span class="fw-semibold text-secondary">Menampilkan <strong><?= count($balitaList) ?></strong> balita</span>
    </div>
    <div class="table-responsive">
        <table class="table-modern" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Balita & NIK</th>
                    <th>Jenis Kelamin</th>
                    <th>Usia & TTL</th>
                    <th>Orang Tua</th>
                    <th>BB / TB Terkini</th>
                    <th>Status Gizi</th>
                    <th class="text-end" style="min-width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($balitaList)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Tidak ada data balita yang cocok dengan filter.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($balitaList as $b): ?>
                        <tr>
                            <td class="text-center fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($b['nama_balita']) ?></div>
                                <div class="small text-muted font-monospace">NIK: <?= htmlspecialchars($b['nik']) ?></div>
                            </td>
                            <td>
                                <?php if ($b['jenis_kelamin'] === 'L'): ?>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 rounded-pill">
                                        <i class="fa-solid fa-mars me-1"></i> Laki-laki
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">
                                        <i class="fa-solid fa-venus me-1"></i> Perempuan
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= format_usia_lengkap($b['tanggal_lahir']) ?></div>
                                <div class="small text-muted"><?= htmlspecialchars($b['tempat_lahir']) ?>, <?= date('d/m/Y', strtotime($b['tanggal_lahir'])) ?></div>
                            </td>
                            <td>
                                <div><i class="bi bi-person text-secondary me-1"></i> Ibu: <?= htmlspecialchars($b['nama_ibu']) ?></div>
                                <div class="small text-muted"><i class="bi bi-telephone text-secondary me-1"></i> <?= htmlspecialchars($b['no_telp_ortu']) ?></div>
                            </td>
                            <td>
                                <?php if ($b['bb_terakhir']): ?>
                                    <span class="fw-bold text-dark"><?= $b['bb_terakhir'] ?> kg</span> / 
                                    <span class="text-secondary"><?= $b['tb_terakhir'] ?> cm</span>
                                <?php else: ?>
                                    <span class="text-muted small">Lahir: <?= $b['bb_lahir'] ?> kg / <?= $b['tb_lahir'] ?> cm</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $b['status_gizi_terakhir'] ? badge_status_gizi($b['status_gizi_terakhir']) : '<span class="badge bg-light text-muted">Belum Ditimbang</span>' ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('modules/balita/detail.php?id=' . $b['id']) ?>" class="btn btn-outline-success" title="Detail & Grafik">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('modules/balita/edit.php?id=' . $b['id']) ?>" class="btn btn-outline-primary" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/balita/hapus.php?id=' . $b['id']) ?>', '<?= addslashes($b['nama_balita']) ?>')" class="btn btn-outline-danger" title="Hapus">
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
