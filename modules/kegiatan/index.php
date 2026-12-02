<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kegiatan/index.php
 * Manajemen Jadwal Kegiatan Posyandu
 */
$pageTitle = 'Jadwal Kegiatan Posyandu';
$activeMenu = 'kegiatan';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();

// Filter & Pencarian
$search = clean($_GET['search'] ?? '');
$filter_status = clean($_GET['status'] ?? '');

$sql = "SELECT * FROM kegiatan_posyandu WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (nama_kegiatan LIKE :s1 OR lokasi LIKE :s2 OR nama_petugas LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

if (!empty($filter_status)) {
    $sql .= " AND status_kegiatan = :status";
    $params[':status'] = $filter_status;
}

$sql .= " ORDER BY tanggal_kegiatan DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$kegiatanList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Agenda & Jadwal Kegiatan Posyandu</h3>
        <p class="text-muted mb-0">Atur agenda penimbangan, sosialisasi kesehatan, dan penyuluhan gizi masyarakat.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/kegiatan/tambah.php') ?>" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-calendar-plus-fill me-1"></i> Tambah Kegiatan Baru
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-icon-group">
                <i class="bi bi-search field-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama kegiatan, lokasi, atau petugas..." value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-icon-group">
                <i class="bi bi-tag field-icon"></i>
                <select name="status" class="form-select">
                    <option value="">Semua Status Kegiatan</option>
                    <option value="Akan Datang" <?= ($filter_status === 'Akan Datang') ? 'selected' : '' ?>>Akan Datang</option>
                    <option value="Sedang Berjalan" <?= ($filter_status === 'Sedang Berjalan') ? 'selected' : '' ?>>Sedang Berjalan</option>
                    <option value="Selesai" <?= ($filter_status === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
            <?php if (!empty($search) || !empty($filter_status)): ?>
                <a href="<?= base_url('modules/kegiatan/index.php') ?>" class="btn btn-glass-dark" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Tampilan Kartu Kegiatan Modern -->
<div class="row g-4 mb-4">
    <?php if (empty($kegiatanList)): ?>
        <div class="col-12">
            <div class="card-modern p-5 text-center text-muted">
                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary"></i>
                Tidak ada agenda kegiatan posyandu yang cocok.
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($kegiatanList as $k): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card-modern h-100 d-flex flex-column justify-content-between p-4">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <?= badge_status_kegiatan($k['status_kegiatan']) ?>
                            <span class="small text-muted fw-semibold">
                                <i class="bi bi-people me-1"></i> <?= htmlspecialchars($k['target_peserta']) ?>
                            </span>
                        </div>
                        <h5 class="fw-bold text-dark mt-2 mb-2"><?= htmlspecialchars($k['nama_kegiatan']) ?></h5>
                        <p class="small text-muted mb-3" style="min-height: 40px;">
                            <?= htmlspecialchars(substr($k['keterangan'] ?? '-', 0, 100)) ?><?= (strlen($k['keterangan'] ?? '') > 100) ? '...' : '' ?>
                        </p>
                    </div>

                    <div class="border-top pt-3 small">
                        <div class="d-flex align-items-center gap-2 mb-2 text-secondary">
                            <i class="bi bi-calendar3 text-success"></i>
                            <span class="fw-medium text-dark"><?= tgl_indo($k['tanggal_kegiatan']) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 text-secondary">
                            <i class="bi bi-clock text-primary"></i>
                            <span><?= substr($k['waktu_mulai'], 0, 5) ?> - <?= substr($k['waktu_selesai'], 0, 5) ?> WIB</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 text-secondary">
                            <i class="bi bi-geo-alt-fill text-danger"></i>
                            <span class="text-truncate"><?= htmlspecialchars($k['lokasi']) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-3 text-secondary">
                            <i class="bi bi-person-badge text-warning"></i>
                            <span class="text-truncate">Petugas: <?= htmlspecialchars($k['nama_petugas']) ?></span>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <a href="<?= base_url('modules/kegiatan/edit.php?id=' . $k['id']) ?>" class="btn btn-sm btn-outline-primary px-3 rounded-pill">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </a>
                            <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/kegiatan/hapus.php?id=' . $k['id']) ?>', 'Kegiatan <?= addslashes($k['nama_kegiatan']) ?>')" class="btn btn-sm btn-outline-danger px-3 rounded-pill">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
