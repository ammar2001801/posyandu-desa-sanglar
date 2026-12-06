<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/imunisasi/index.php
 * Pencatatan & Jadwal Imunisasi Balita
 */
$pageTitle = 'Data Imunisasi Balita';
$activeMenu = 'imunisasi';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();

// Filter & Pencarian
$search = clean($_GET['search'] ?? '');
$filter_jenis = clean($_GET['jenis'] ?? '');
$filter_status = clean($_GET['status'] ?? '');

$sql = "
    SELECT i.*, b.nama_balita, b.nik as nik_balita, b.tanggal_lahir, b.jenis_kelamin, b.no_telp_ortu, b.nama_ibu
    FROM imunisasi i
    JOIN balita b ON i.balita_id = b.id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (b.nama_balita LIKE :s1 OR b.nik LIKE :s2 OR i.jenis_imunisasi LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

if (!empty($filter_jenis)) {
    $sql .= " AND i.jenis_imunisasi LIKE :jenis";
    $params[':jenis'] = "%{$filter_jenis}%";
}

if (!empty($filter_status)) {
    $sql .= " AND i.status_imunisasi = :status";
    $params[':status'] = $filter_status;
}

$sql .= " ORDER BY i.tanggal_pemberian DESC, i.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$imunisasiList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Pencatatan Imunisasi Balita</h3>
        <p class="text-muted mb-0">Pantau kelengkapan vaksinasi dasar dan lanjutan untuk perlindungan anak.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/imunisasi/tambah.php') ?>" class="btn btn-primary-custom shadow-sm">
            <i class="fa-solid fa-syringe me-1"></i> Catat Pemberian Vaksin
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-icon-group">
                <i class="bi bi-search field-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama balita / jenis vaksin..." value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        <div class="col-md-3">
            <div class="input-icon-group">
                <i class="fa-solid fa-syringe field-icon"></i>
                <select name="jenis" class="form-select">
                    <option value="">Semua Jenis Vaksin</option>
                    <option value="Hepatitis" <?= ($filter_jenis === 'Hepatitis') ? 'selected' : '' ?>>Hepatitis B</option>
                    <option value="BCG" <?= ($filter_jenis === 'BCG') ? 'selected' : '' ?>>BCG</option>
                    <option value="Polio" <?= ($filter_jenis === 'Polio') ? 'selected' : '' ?>>Polio (Tetes / Suntik)</option>
                    <option value="DPT" <?= ($filter_jenis === 'DPT') ? 'selected' : '' ?>>DPT-HB-Hib</option>
                    <option value="Campak" <?= ($filter_jenis === 'Campak') ? 'selected' : '' ?>>Campak / MR</option>
                    <option value="PCV" <?= ($filter_jenis === 'PCV') ? 'selected' : '' ?>>PCV</option>
                    <option value="Rotavirus" <?= ($filter_jenis === 'Rotavirus') ? 'selected' : '' ?>>Rotavirus</option>
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="input-icon-group">
                <i class="bi bi-check2-circle field-icon"></i>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Selesai" <?= ($filter_status === 'Selesai') ? 'selected' : '' ?>>Selesai Diberikan</option>
                    <option value="Terjadwal" <?= ($filter_status === 'Terjadwal') ? 'selected' : '' ?>>Terjadwal</option>
                    <option value="Tertunda" <?= ($filter_status === 'Tertunda') ? 'selected' : '' ?>>Tertunda</option>
                </select>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
            <?php if (!empty($search) || !empty($filter_jenis) || !empty($filter_status)): ?>
                <a href="<?= base_url('modules/imunisasi/index.php') ?>" class="btn btn-glass-dark" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <span class="fw-semibold text-secondary">Total <strong><?= count($imunisasiList) ?></strong> riwayat vaksinasi</span>
    </div>
    <div class="table-responsive">
        <table class="table-modern" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Tgl Pemberian</th>
                    <th>Nama Balita & NIK</th>
                    <th>Jenis Vaksin</th>
                    <th>Dosis</th>
                    <th>Petugas / Bidan</th>
                    <th>Jadwal Vaksin Berikutnya</th>
                    <th>Status</th>
                    <th class="text-end" style="min-width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($imunisasiList)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Tidak ada data imunisasi yang ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($imunisasiList as $im): ?>
                        <tr>
                            <td class="text-center fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= tgl_indo($im['tanggal_pemberian']) ?></div>
                            </td>
                            <td>
                                <a href="<?= base_url('modules/balita/detail.php?id=' . $im['balita_id']) ?>" class="fw-bold text-dark text-decoration-none hover-primary">
                                    <?= htmlspecialchars($im['nama_balita']) ?>
                                </a>
                                <div class="small text-muted font-monospace">NIK: <?= htmlspecialchars($im['nik_balita']) ?></div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill fs-xs">
                                    <i class="fa-solid fa-shield-virus me-1"></i> <?= htmlspecialchars($im['jenis_imunisasi']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($im['dosis']) ?></td>
                            <td><?= htmlspecialchars($im['nama_petugas']) ?></td>
                            <td>
                                <?php if ($im['jadwal_berikutnya']): ?>
                                    <div class="fw-semibold text-dark"><i class="bi bi-calendar-event text-info me-1"></i> <?= tgl_indo($im['jadwal_berikutnya']) ?></div>
                                <?php else: ?>
                                    <span class="text-muted small">- Selesai Lengkap -</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill">
                                    <i class="bi bi-check-circle-fill me-1"></i> <?= htmlspecialchars($im['status_imunisasi']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <?php
                                        $waMsgImun = "Assalamu'alaikum Ibu {$im['nama_ibu']}, kami dari " . get_setting('nama_posyandu', 'Posyandu Desa Sanglar') . " mengingatkan jadwal imunisasi lanjutan ananda {$im['nama_balita']} pada tanggal " . tgl_indo($im['jadwal_berikutnya']) . ". Mohon membawa Buku KIA. Terima kasih.";
                                        $waUrlImun = !empty($im['no_telp_ortu']) ? wa_link($im['no_telp_ortu'], $waMsgImun) : '';
                                    ?>
                                    <?php if (!empty($waUrlImun) && !empty($im['jadwal_berikutnya'])): ?>
                                        <a href="<?= htmlspecialchars($waUrlImun) ?>" target="_blank" class="btn btn-success text-white" title="Kirim Pengingat Jadwal WA">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('modules/balita/detail.php?id=' . $im['balita_id']) ?>" class="btn btn-outline-success" title="Buku KMS">
                                        <i class="bi bi-book"></i>
                                    </a>
                                    <a href="<?= base_url('modules/imunisasi/edit.php?id=' . $im['id']) ?>" class="btn btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/imunisasi/hapus.php?id=' . $im['id']) ?>', 'Imunisasi <?= addslashes($im['jenis_imunisasi']) ?>')" class="btn btn-outline-danger" title="Hapus">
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
