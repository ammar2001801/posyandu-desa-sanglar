<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: layouts/navbar.php
 */
?>
<div class="app-main">
    <header class="app-topbar">
        <div class="d-flex align-items-center gap-2 gap-md-3">
            <button type="button" class="topbar-toggle-btn" id="sidebarToggle" title="Toggle Sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <span class="system-badge d-none d-sm-inline-flex">
                    <i class="bi bi-hospital"></i> <?= htmlspecialchars(get_setting('nama_posyandu', 'Posyandu Desa Sanglar')) ?>
                </span>
                <span class="fw-bold text-dark d-inline-flex d-sm-none align-items-center gap-1" style="font-size: 0.9rem;">
                    <i class="fa-solid fa-heart-pulse text-pink"></i> <?= htmlspecialchars(get_setting('nama_desa', 'Desa Sanglar')) ?>
                </span>
            </div>
        </div>

        <div class="topbar-actions">
            <!-- Link ke Portal Publik -->
            <a href="<?= base_url('portal.php') ?>" target="_blank" class="btn btn-sm btn-glass-dark rounded-pill px-2.5 px-md-3 py-1.5 d-inline-flex align-items-center" title="Buka Portal Beranda Publik">
                <i class="bi bi-globe me-md-1 text-pink"></i> <span class="d-none d-md-inline">Portal Warga</span>
            </a>

            <!-- Tanggal Hari Ini -->
            <div class="d-none d-lg-flex align-items-center topbar-date-pill">
                <i class="bi bi-calendar3 me-1.5 text-pink"></i>
                <?= tgl_indo(date('Y-m-d')) ?>
            </div>

            <!-- Quick Add Shortcut -->
            <div class="dropdown">
                <button class="btn btn-sm btn-gradient-success btn-shine dropdown-toggle rounded-pill px-2.5 px-md-3 py-1.5" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-plus-circle-fill me-sm-1"></i> <span class="d-none d-sm-inline">Entri Cepat</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                    <li><h6 class="dropdown-header text-uppercase fs-xs">Form Pelayanan</h6></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('modules/pemeriksaan/tambah.php') ?>"><i class="fa-solid fa-stethoscope text-pink me-2"></i> Periksa Balita</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('modules/imunisasi/tambah.php') ?>"><i class="fa-solid fa-syringe text-info me-2"></i> Catat Imunisasi</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('modules/balita/tambah.php') ?>"><i class="fa-solid fa-baby text-primary me-2"></i> Registrasi Balita</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('modules/ibu-hamil/tambah.php') ?>"><i class="fa-solid fa-person-pregnant text-danger me-2"></i> Registrasi Ibu Hamil</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('modules/lansia/tambah.php') ?>"><i class="fa-solid fa-person-cane text-pink me-2"></i> Registrasi Lansia</a></li>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button class="btn p-0 border-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar-circle" style="width: 38px; height: 38px;">
                        <?= strtoupper(substr($user['nama_lengkap'] ?? 'U', 0, 1)) ?>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3" style="min-width: 200px;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold text-dark"><?= htmlspecialchars($user['nama_lengkap']) ?></div>
                        <div class="small text-muted">@<?= htmlspecialchars($user['username']) ?> &bull; <?= ucfirst($user['role']) ?></div>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="<?= base_url('modules/profil/index.php') ?>">
                            <i class="bi bi-person-lock text-success me-2"></i> Profil & Ganti Password
                        </a>
                    </li>
                    <?php if (is_admin()): ?>
                    <li>
                        <a class="dropdown-item py-2" href="<?= base_url('modules/pengaturan/index.php') ?>">
                            <i class="bi bi-sliders text-primary me-2"></i> Pengaturan Posyandu
                        </a>
                    </li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger" href="<?= base_url('auth/logout.php') ?>" onclick="return confirmLogout(event, this.href)">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="app-content">
        <!-- Flash Message Container -->
        <?= display_flash() ?>
