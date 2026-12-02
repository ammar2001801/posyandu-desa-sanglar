/**
 * SISTEM INFORMASI POSYANDU DIGITAL (SIPOSYANDU)
 * Main JavaScript Controller
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Sidebar Toggle Logic (HP & Tablet Drawer)
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const backdrop = document.getElementById('sidebarBackdrop');

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('show');
        if (backdrop) backdrop.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const isOpening = !sidebar.classList.contains('show');
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
            document.body.style.overflow = isOpening ? 'hidden' : '';
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });

    // 2. Convert PHP Flash Alerts into Sleek Floating Glass Toasts (Sonner style)
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alertEl) {
        if (typeof ModernUI !== 'undefined') {
            let type = 'info';
            let title = 'Informasi';
            if (alertEl.classList.contains('alert-success')) { type = 'success'; title = 'Berhasil'; }
            else if (alertEl.classList.contains('alert-danger')) { type = 'danger'; title = 'Gagal'; }
            else if (alertEl.classList.contains('alert-warning')) { type = 'warning'; title = 'Perhatian'; }

            const msgContainer = alertEl.querySelector('.flex-grow-1');
            const msgHtml = msgContainer ? msgContainer.innerHTML : alertEl.textContent.trim();
            ModernUI.toast({ type: type, title: title, message: msgHtml, duration: 4200 });
            alertEl.remove();
        } else {
            setTimeout(function () {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                if (bsAlert) bsAlert.close();
            }, 5000);
        }
    });

    // 3. Initialize Bootstrap Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // 4. Client-side Quick Search for Tables (if present)
    const tableSearchInput = document.getElementById('tableSearchInput');
    if (tableSearchInput) {
        tableSearchInput.addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#dataTable tbody tr');
            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
            });
        });
    }

    // 5. Ultra-Modern 2026 Delete Confirmation Dialog (Shadcn / Apple Glass Style)
    window.confirmDelete = function (url, name) {
        if (typeof ModernUI !== 'undefined') {
            ModernUI.confirm({
                type: 'danger',
                title: 'Hapus Data Ini?',
                message: `Data <strong>${name}</strong> akan dihapus permanen dari sistem dan tidak dapat dikembalikan.`,
                confirmText: '<i class="bi bi-trash3"></i> Ya, Hapus',
                cancelText: 'Batal',
                confirmKind: 'danger'
            }).then(function (ok) {
                if (ok) window.location.href = url;
            });
        } else if (confirm(`Apakah Anda yakin ingin menghapus data "${name}"?`)) {
            window.location.href = url;
        }
    };

    // 6. Ultra-Modern 2026 Logout Confirmation Dialog
    window.confirmLogout = function (event, url) {
        if (event) event.preventDefault();
        if (typeof ModernUI !== 'undefined') {
            ModernUI.confirm({
                type: 'logout',
                title: 'Keluar dari Posyandu?',
                message: 'Sesi login Anda saat ini akan diakhiri dan Anda akan diarahkan kembali ke halaman login.',
                confirmText: '<i class="bi bi-box-arrow-right"></i> Ya, Keluar',
                cancelText: 'Tetap Masuk',
                confirmKind: 'danger'
            }).then(function (ok) {
                if (ok) window.location.href = url;
            });
        } else if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
            window.location.href = url;
        }
        return false;
    };
});
