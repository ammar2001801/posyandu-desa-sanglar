<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: modules/kader/index.php
 * Manajemen Data Kader & Akun Pengguna (Khusus Administrator)
 */
$pageTitle = 'Manajemen Data Kader';
$activeMenu = 'kader';

require_once __DIR__ . '/../../layouts/header.php';
require_once __DIR__ . '/../../layouts/sidebar.php';
require_once __DIR__ . '/../../layouts/navbar.php';

// Pastikan hanya role admin yang boleh mengakses modul ini
require_admin();

$db = get_db();

// Filter & Pencarian
$search = clean($_GET['search'] ?? '');

$sql = "
    SELECT k.*, u.id as user_id, u.username, u.role, u.status as user_status
    FROM kader k
    LEFT JOIN users u ON u.kader_id = k.id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (k.nama_kader LIKE :s1 OR k.nik LIKE :s2 OR k.jabatan LIKE :s3 OR u.username LIKE :s4)";
    $params[':s1'] = "%{$search}%";
    $params[':s2'] = "%{$search}%";
    $params[':s3'] = "%{$search}%";
    $params[':s4'] = "%{$search}%";
}

$sql .= " ORDER BY k.id ASC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$kaderList = $stmt->fetchAll();
?>

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1">Manajemen Kader & Akun Petugas</h3>
        <p class="text-muted mb-0">Kelola daftar kader posyandu, jabatan, hak akses sistem, dan akun login.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('modules/kader/tambah.php') ?>" class="btn btn-primary-custom shadow-sm">
            <i class="bi bi-person-plus-fill me-1"></i> Tambah Kader & Akun Baru
        </a>
    </div>
</div>

<!-- Table Card -->
<div class="card-modern">
    <div class="card-header-modern">
        <span class="fw-semibold text-secondary">Total <strong><?= count($kaderList) ?></strong> kader terdaftar</span>
        <div class="input-icon-group" style="max-width: 300px;">
            <i class="bi bi-search field-icon"></i>
            <input type="text" id="tableSearchInput" class="form-control" placeholder="Cari nama / username...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table-modern" id="dataTable">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kader & NIK</th>
                    <th>Jabatan</th>
                    <th>Kontak & Alamat</th>
                    <th>Akun Login</th>
                    <th>Hak Akses (Role)</th>
                    <th>Status</th>
                    <th class="text-end" style="min-width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kaderList)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-2 d-block mb-2 text-secondary"></i>
                            Tidak ada data kader posyandu.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($kaderList as $k): ?>
                        <tr>
                            <td class="text-center fw-medium text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar-circle" style="width: 36px; height: 36px; font-size: 0.85rem;">
                                        <?= strtoupper(substr($k['nama_kader'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($k['nama_kader']) ?></div>
                                        <div class="small text-muted font-monospace">NIK: <?= htmlspecialchars($k['nik']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-medium">
                                    <?= htmlspecialchars($k['jabatan']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark"><i class="bi bi-telephone text-success me-1"></i> <?= htmlspecialchars($k['no_telp']) ?></div>
                                <div class="small text-muted text-truncate" style="max-width: 220px;"><?= htmlspecialchars($k['alamat']) ?></div>
                            </td>
                            <td>
                                <?php if ($k['username']): ?>
                                    <span class="font-monospace small bg-light px-2 py-1 rounded text-dark">
                                        @<?= htmlspecialchars($k['username']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">Belum ada akun</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($k['role'] === 'admin'): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 rounded-pill">
                                        <i class="bi bi-shield-lock-fill me-1"></i> Administrator
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill">
                                        <i class="bi bi-person-check-fill me-1"></i> Kader
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= ($k['status_aktif'] == 1) ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> px-2.5 py-1 rounded-pill">
                                    <?= ($k['status_aktif'] == 1) ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('modules/kader/edit.php?id=' . $k['id']) ?>" class="btn btn-outline-primary" title="Edit Data & Akses">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="confirmDelete('<?= base_url('modules/kader/hapus.php?id=' . $k['id']) ?>', 'Kader <?= addslashes($k['nama_kader']) ?>')" class="btn btn-outline-danger" title="Hapus">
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
