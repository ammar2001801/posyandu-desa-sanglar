<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: layouts/footer.php
 */
?>
    </div> <!-- End .app-content -->

    <footer class="app-footer">
        <div>
            &copy; <?= date('Y') ?> <strong><?= htmlspecialchars(get_setting('nama_posyandu', 'Posyandu Desa Sanglar')) ?></strong> &bull; Posyandu Digital
        </div>
        <div class="d-none d-sm-block">
            <span class="text-muted">Pelayanan Kesehatan Terpadu Balita, Ibu Hamil & Lansia</span>
        </div>
    </footer>
</div> <!-- End .app-main -->
</div> <!-- End .app-wrapper -->

<?php $dockActive = $activeMenu ?? ''; ?>
<!-- Floating Glass Mobile Bottom App Dock (HP & Tablet) -->
<nav class="mobile-bottom-dock" aria-label="Navigasi Cepat Mobile">
    <a href="<?= base_url('modules/dashboard/index.php') ?>" class="mobile-dock-item <?= ($dockActive === 'dashboard') ? 'active' : '' ?>">
        <i class="bi bi-grid-fill"></i>
        <span>Beranda</span>
    </a>
    <a href="<?= base_url('modules/balita/index.php') ?>" class="mobile-dock-item <?= ($dockActive === 'balita') ? 'active' : '' ?>">
        <i class="fa-solid fa-baby"></i>
        <span>Balita</span>
    </a>
    <a href="<?= base_url('modules/pemeriksaan/tambah.php') ?>" class="mobile-dock-item dock-center-fab" title="Catat Pemeriksaan Cepat">
        <i class="bi bi-plus-lg"></i>
    </a>
    <a href="<?= base_url('modules/lansia/index.php') ?>" class="mobile-dock-item <?= ($dockActive === 'lansia') ? 'active' : '' ?>">
        <i class="fa-solid fa-person-cane"></i>
        <span>Lansia</span>
    </a>
    <a href="javascript:void(0)" class="mobile-dock-item" onclick="document.getElementById('sidebarToggle')?.click()">
        <i class="bi bi-list"></i>
        <span>Menu</span>
    </a>
</nav>

<!-- Bootstrap 5.3.3 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js 4.4.x via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Ultra-Modern 2026 UI Plugin (Glass Toast & SaaS Dialog) -->
<script src="<?= base_url('assets/js/modern-ui.js?v=7.0') ?>"></script>

<!-- Custom App JS -->
<script src="<?= base_url('assets/js/main.js?v=7.0') ?>"></script>
<script src="<?= base_url('assets/js/nutrition-calc.js?v=7.0') ?>"></script>

<?php if (isset($extraScripts)): ?>
    <?= $extraScripts ?>
<?php endif; ?>

</body>
</html>
