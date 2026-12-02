<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/ibu-hamil/index.php
 * Manajemen Data Ibu Hamil
 */
$pageTitle = 'Manajemen Data Ibu Hamil';
$activeMenu = 'ibu-hamil';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

$db = get_db();

// Filter & Pencarian
$search = clean($_GET['search'] ?? '');
$filter_status = clean($_GET['status'] ?? '');

$sql = "SELECT ih.*, 
        (SELECT COUNT(*) FROM pemeriksaan_ibu_hamil pih WHERE pih.ibu_hamil_id = ih.id) as total_periksa,
        (SELECT tanggal_pemeriksaan FROM pemeriksaan_ibu_hamil pih WHERE pih.ibu_hamil_id = ih.id ORDER BY tanggal_pemeriksaan DESC LIMIT 1) as tgl_periksa_terakhir
        FROM ibu_hamil ih WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (ih.nama_ibu LIKE :s1 OR ih.nik LIKE :s2 OR ih.nama_suami LIKE :s3)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
}

if (!empty($filter_status)) {
    $sql .= " AND ih.status_kehamilan = :status";
    $params[':status'] = $filter_status;
}

$sql .= " ORDER BY ih.hpl ASC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$bumilList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Data Ibu Hamil Terdaftar</h3>
        <p class="text-muted mb-0">Pemantauan Antenatal Care (ANC), HPL, dan deteksi dini kehamilan berisiko.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/ibu-hamil/tambah.php') ?>" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Registrasi Ibu Hamil
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card-modern p-3 mb-4">
    <form method="GET" action="" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-icon-group">
                <i class="bi bi-search field-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Cari nama ibu, NIK, atau nama suami..." value="<?= htmlspecialchars($search) ?>">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-icon-group">
                <i class="bi bi-heart-pulse field-icon"></i>
                <select name="status" class="form-select">
                    <option value="">Semua Status Kehamilan</option>
                    <option value="Normal" <?= ($filter_status === 'Normal') ? 'selected' : '' ?>>Normal</option>
                    <option value="Risiko Tinggi (Resti)" <?= ($filter_status === 'Risiko Tinggi (Resti)') ? 'selected' : '' ?>>Risiko Tinggi (Resti)</option>
                    <option value="Kekurangan Energi Kronis (KEK)" <?= ($filter_status === 'Kekurangan Energi Kronis (KEK)') ? 'selected' : '' ?>>Kekurangan Energi Kronis (KEK)</option>
                    <option value="Melahirkan" <?= ($filter_status === 'Melahirkan') ? 'selected' : '' ?>>Melahirkan</option>
                    <option value="Selesai" <?= ($filter_status === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                </select>
            </div>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-gradient-success btn-shine flex-grow-1"><i class="bi bi-filter"></i> Filter</button>
            <?php if (!empty($search) || !empty($filter_status)): ?>
                <a href="<?= base_url('modules/ibu-hamil/index.php') ?>" class="btn btn-glass-dark" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <span class="fw-semibold text-secondary">Menampilkan <strong><?= count($bumilList) ?></strong> ibu hamil</span>
    </div>
    <div class="table-responsive">
        <table class="table-modern" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Ibu & NIK</th>
                    <th>Nama Suami</th>
                    <th>Usia Kehamilan</th>
                    <th>Hari Perkiraan Lahir (HPL)</th>
                    <th>Kontak / Telp</th>
                    <th>Status Kehamilan</th>
                    <th>Pemeriksaan</th>
                    <th class="text-end" style="min-width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bumilList)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Tidak ada data ibu hamil yang sesuai.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($bumilList as $b): ?>
                        <tr>
                            <td class="text-center fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= htmlspecialchars($b['nama_ibu']) ?></div>
                                <div class="small text-muted font-monospace">NIK: <?= htmlspecialchars($b['nik']) ?></div>
                            </td>
                            <td>
                                <div class="text-dark fw-medium"><?= htmlspecialchars($b['nama_suami'] ?: '-') ?></div>
                                <div class="small text-muted">Gol. Darah: <strong><?= $b['golongan_darah'] ?></strong></div>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 rounded-pill">
                                    <i class="bi bi-hourglass-split me-1"></i> <?= $b['usia_kehamilan'] ?> Minggu
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?= tgl_indo($b['hpl']) ?></div>
                                <?php
                                $diff = (new DateTime())->diff(new DateTime($b['hpl']));
                                if ($diff->invert) {
                                    echo '<span class="small text-muted">Lewat HPL</span>';
                                } else {
                                    echo '<span class="small text-success">' . $diff->days . ' hari lagi</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $b['no_telp'])) ?>" target="_blank" class="small text-decoration-none">
                                    <i class="bi bi-whatsapp text-success me-1"></i> <?= htmlspecialchars($b['no_telp']) ?>
                                </a>
                            </td>
                            <td><?= badge_status_hamil($b['status_kehamilan']) ?></td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <?= (int)$b['total_periksa'] ?> kali
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('modules/ibu-hamil/detail.php?id=' . $b['id']) ?>" class="btn btn-outline-success" title="Detail & Riwayat ANC">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('modules/ibu-hamil/edit.php?id=' . $b['id']) ?>" class="btn btn-outline-primary" title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/ibu-hamil/hapus.php?id=' . $b['id']) ?>', '<?= addslashes($b['nama_ibu']) ?>')" class="btn btn-outline-danger" title="Hapus">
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
