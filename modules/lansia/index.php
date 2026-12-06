<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/lansia/index.php
 * Manajemen Data Posyandu Lansia
 */
$pageTitle  = 'Manajemen Data Lansia';
$activeMenu = 'lansia';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();
ensure_lansia_tables($db);

// Filter & Pencarian
$search        = clean($_GET['search'] ?? '');
$filter_jk     = clean($_GET['jk'] ?? '');
$filter_status = clean($_GET['status'] ?? '1');

$sql = "SELECT l.*,
        (SELECT tekanan_darah FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY tanggal_pemeriksaan DESC, id DESC LIMIT 1) as tensi_terakhir,
        (SELECT status_kesehatan FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id ORDER BY tanggal_pemeriksaan DESC, id DESC LIMIT 1) as status_terakhir,
        (SELECT COUNT(*) FROM pemeriksaan_lansia pl WHERE pl.lansia_id = l.id) as total_periksa
        FROM lansia l WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (l.nama_lansia LIKE :s1 OR l.nik LIKE :s2 OR l.nama_keluarga LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

if (!empty($filter_jk)) {
    $sql .= " AND l.jenis_kelamin = :jk";
    $params[':jk'] = $filter_jk;
}

if ($filter_status !== '') {
    $sql .= " AND l.status_aktif = :status";
    $params[':status'] = (int)$filter_status;
}

$sql .= " ORDER BY l.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$lansiaList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Data Posyandu Lansia</h3>
        <p class="text-muted mb-0">Kelola pendataan lanjut usia, pemantauan tekanan darah, gula darah, kolesterol, dan asam urat.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/lansia/tambah.php') ?>" class="btn btn-primary-custom btn-shine shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Registrasi Lansia Baru
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-icon-group">
                <i class="bi bi-search field-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama lansia, NIK, atau nama keluarga..." value="<?= htmlspecialchars($search) ?>">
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
                    <option value="0" <?= ($filter_status === '0') ? 'selected' : '' ?>>Nonaktif</option>
                    <option value="" <?= ($filter_status === '') ? 'selected' : '' ?>>Semua Status</option>
                </select>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
            <?php if (!empty($search) || !empty($filter_jk) || $filter_status !== '1'): ?>
                <a href="<?= base_url('modules/lansia/index.php') ?>" class="btn btn-glass-dark" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <span class="fw-semibold text-secondary">Menampilkan <strong><?= count($lansiaList) ?></strong> lansia terdaftar</span>
    </div>
    <div class="table-responsive">
        <table class="table-modern" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Lansia & NIK</th>
                    <th>Usia & JK</th>
                    <th>Keluarga & Kontak</th>
                    <th>Riwayat Penyakit</th>
                    <th>Tensi / Kondisi Terkini</th>
                    <th class="text-end" style="min-width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lansiaList)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-person-cane fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada data lansia terdaftar. Klik tombol <strong>Registrasi Lansia Baru</strong> untuk mulai mendata.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($lansiaList as $l): ?>
                        <?php
                            $usiaThn = 0;
                            if (!empty($l['tanggal_lahir'])) {
                                $usiaThn = (new DateTime($l['tanggal_lahir']))->diff(new DateTime())->y;
                            }
                        ?>
                        <tr>
                            <td class="text-center fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <a href="<?= base_url('modules/lansia/detail.php?id=' . $l['id']) ?>" class="fw-bold text-dark text-decoration-none hover-primary">
                                    <?= htmlspecialchars($l['nama_lansia']) ?>
                                </a>
                                <div class="small mt-0.5">NIK: <?= render_nik($l['nik']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?= $usiaThn ?> Tahun</div>
                                <span class="badge <?= ($l['jenis_kelamin'] === 'L') ? 'bg-info-subtle text-info' : 'bg-danger-subtle text-danger' ?> rounded-pill px-2 py-0.5 mt-1">
                                    <?= ($l['jenis_kelamin'] === 'L') ? 'Laki-laki' : 'Perempuan' ?>
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium text-dark"><?= htmlspecialchars($l['nama_keluarga'] ?: '-') ?></div>
                                <div class="small text-muted"><i class="bi bi-telephone me-1"></i> <?= htmlspecialchars($l['no_telp'] ?: '-') ?></div>
                            </td>
                            <td>
                                <span class="small text-secondary"><?= htmlspecialchars($l['riwayat_penyakit'] ?: 'Tidak Ada') ?></span>
                            </td>
                            <td>
                                <?php if (!empty($l['tensi_terakhir'])): ?>
                                    <div class="fw-bold text-dark mb-1"><i class="bi bi-heart-pulse text-danger me-1"></i> <?= htmlspecialchars($l['tensi_terakhir']) ?> mmHg</div>
                                    <?= badge_status_lansia($l['status_terakhir']) ?>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border rounded-pill">Belum Diperiksa</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('modules/lansia/detail.php?id=' . $l['id']) ?>" class="btn btn-outline-success" title="Detail & Periksa Lansia">
                                        <i class="bi bi-heart-pulse"></i>
                                    </a>
                                    <a href="<?= base_url('modules/lansia/edit.php?id=' . $l['id']) ?>" class="btn btn-outline-primary" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/lansia/hapus.php?id=' . $l['id']) ?>', '<?= addslashes($l['nama_lansia']) ?>')" class="btn btn-outline-danger" title="Hapus">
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
