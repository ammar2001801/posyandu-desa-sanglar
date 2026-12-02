/**
 * SISTEM INFORMASI POSYANDU DIGITAL (SIPOSYANDU)
 * Main JavaScript Controller
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Sidebar Toggle Logic
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }

    // 2. Auto Dismiss Flash Alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 5000);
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
                if (text.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // 5. Modern Delete Confirmation Helper (SweetAlert2)
    window.confirmDelete = function (url, name) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Hapus Data Ini?',
                html: `Data <strong>${name}</strong> akan dihapus permanen dan tidak dapat dikembalikan.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-trash3 me-1"></i> Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'swal-btn-danger',
                    cancelButton: 'swal-btn-cancel'
                },
                buttonsStyling: false
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else if (confirm(`Apakah Anda yakin ingin menghapus data "${name}"? Data yang dihapus tidak dapat dikembalikan.`)) {
            window.location.href = url;
        }
    };

    // 6. Modern Logout Confirmation Helper (SweetAlert2)
    window.confirmLogout = function (event, url) {
        if (event) event.preventDefault();
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Keluar dari Sistem?',
                text: 'Sesi Anda saat ini akan diakhiri dan Anda akan diarahkan ke halaman login.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: '<i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    confirmButton: 'swal-btn-danger',
                    cancelButton: 'swal-btn-cancel'
                },
                buttonsStyling: false
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        } else if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
            window.location.href = url;
        }
        return false;
    };
});
