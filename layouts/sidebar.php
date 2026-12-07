<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: layouts/sidebar.php
 */
$current_page = $_SERVER['SCRIPT_NAME'] ?? '';
$active = $activeMenu ?? '';
?>
<aside class="app-sidebar" id="appSidebar">
    <!-- Sidebar Header / Logo -->
    <div class="sidebar-header justify-content-between">
        <a href="<?= base_url('modules/dashboard/index.php') ?>" class="d-flex align-items-center gap-3 text-decoration-none">
            <div class="brand-icon-wrapper">
                <i class="fa-solid fa-heart-pulse fs-5"></i>
            </div>
            <div>
                <div class="brand-title">POSYANDU</div>
                <div class="brand-subtitle"><?= htmlspecialchars(get_setting('nama_desa', 'Desa Sanglar')) ?></div>
            </div>
        </a>
        <button type="button" class="btn btn-sm btn-light border rounded-circle d-lg-none p-0 d-inline-flex align-items-center justify-content-center" id="sidebarCloseBtn" style="width:34px;height:34px;" aria-label="Tutup Menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-body">
        <div class="nav-section-title">Menu Utama</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'dashboard') ? 'active' : '' ?>" href="<?= base_url('modules/dashboard/index.php') ?>" title="Dashboard Utama">
                    <i class="bi bi-grid-fill nav-icon"></i>
                    <span>Dashboard Utama</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-pink" href="<?= base_url('portal.php') ?>" target="_blank" title="Portal Beranda Publik">
                    <i class="bi bi-globe-americas nav-icon text-pink"></i>
                    <span>Portal Beranda Publik</span>
                    <i class="bi bi-box-arrow-up-right ms-auto small text-muted" style="font-size: 0.75rem;"></i>
                </a>
            </li>
        </ul>

        <div class="nav-section-title mt-3">Pelayanan Kesehatan</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'balita') ? 'active' : '' ?>" href="<?= base_url('modules/balita/index.php') ?>" title="Data Balita">
                    <i class="fa-solid fa-baby nav-icon"></i>
                    <span>Data Balita</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'ibu-hamil') ? 'active' : '' ?>" href="<?= base_url('modules/ibu-hamil/index.php') ?>" title="Data Ibu Hamil">
                    <i class="fa-solid fa-person-pregnant nav-icon"></i>
                    <span>Data Ibu Hamil</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'lansia') ? 'active' : '' ?>" href="<?= base_url('modules/lansia/index.php') ?>" title="Data Lansia">
                    <i class="fa-solid fa-person-cane nav-icon"></i>
                    <span>Data Lansia</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'pemeriksaan') ? 'active' : '' ?>" href="<?= base_url('modules/pemeriksaan/index.php') ?>" title="Pemeriksaan Balita">
                    <i class="fa-solid fa-stethoscope nav-icon"></i>
                    <span>Pemeriksaan Balita</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'imunisasi') ? 'active' : '' ?>" href="<?= base_url('modules/imunisasi/index.php') ?>" title="Data Imunisasi">
                    <i class="fa-solid fa-syringe nav-icon"></i>
                    <span>Data Imunisasi</span>
                </a>
            </li>
        </ul>

        <div class="nav-section-title mt-3">Manajemen & Kegiatan</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'kegiatan') ? 'active' : '' ?>" href="<?= base_url('modules/kegiatan/index.php') ?>" title="Jadwal Kegiatan">
                    <i class="bi bi-calendar-check-fill nav-icon"></i>
                    <span>Jadwal Kegiatan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'laporan') ? 'active' : '' ?>" href="<?= base_url('modules/laporan/index.php') ?>" title="Laporan Posyandu">
                    <i class="bi bi-file-earmark-bar-graph-fill nav-icon"></i>
                    <span>Laporan Posyandu</span>
                </a>
            </li>

            <?php if (is_admin()): ?>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'kader') ? 'active' : '' ?>" href="<?= base_url('modules/kader/index.php') ?>" title="Manajemen Kader">
                    <i class="fa-solid fa-users-gear nav-icon"></i>
                    <span>Manajemen Kader</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($active === 'pengaturan') ? 'active' : '' ?>" href="<?= base_url('modules/pengaturan/index.php') ?>" title="Pengaturan & Backup">
                    <i class="bi bi-sliders nav-icon"></i>
                    <span>Pengaturan & Backup</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- Sidebar Footer / User Profile -->
    <div class="sidebar-footer">
        <div class="d-flex align-items-center justify-content-between">
            <div class="user-mini-card">
                <div class="user-avatar-circle">
                    <?= strtoupper(substr($user['nama_lengkap'] ?? 'U', 0, 1)) ?>
                </div>
                <div style="line-height: 1.2;">
                    <div class="fw-semibold text-dark text-truncate" style="max-width: 125px; font-size: 0.85rem;">
                        <?= htmlspecialchars($user['nama_lengkap']) ?>
                    </div>
                    <span class="badge <?= ($user['role'] === 'admin') ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?>" style="font-size: 0.65rem;">
                        <?= ucfirst($user['role']) ?>
                    </span>
                </div>
            </div>
            <a href="<?= base_url('auth/logout.php') ?>" class="text-danger p-2 rounded-circle hover-bg-light" title="Logout" onclick="return confirmLogout(event, this.href)">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </a>
        </div>
    </div>
</aside>
