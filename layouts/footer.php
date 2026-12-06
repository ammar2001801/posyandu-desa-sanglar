<?php
/**
 * SISTEM INFORMASI POSYANDU DIGITAL
 * File: layouts/footer.php
 */
?>
    </div> <!-- End .app-content -->

    <footer class="app-footer">
        <div>
            &copy; <?= date('Y') ?> <strong><?= htmlspecialchars(get_setting('nama_posyandu', 'Posyandu Desa Sanglar')) ?></strong>. Hak Cipta Dilindungi.
        </div>
        <div class="d-none d-sm-block">
            <span class="text-muted">Versi 2.0 &bull; Pelayanan Kesehatan Terpadu</span>
        </div>
    </footer>
</div> <!-- End .app-main -->
</div> <!-- End .app-wrapper -->

<!-- Bootstrap 5.3.3 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js 4.4.x via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Ultra-Modern 2026 UI Plugin (Glass Toast & SaaS Dialog) -->
<script src="<?= base_url('assets/js/modern-ui.js?v=6.0') ?>"></script>

<!-- Custom App JS -->
<script src="<?= base_url('assets/js/main.js?v=6.0') ?>"></script>
<script src="<?= base_url('assets/js/nutrition-calc.js?v=6.0') ?>"></script>

<?php if (isset($extraScripts)): ?>
    <?= $extraScripts ?>
<?php endif; ?>

</body>
</html>
