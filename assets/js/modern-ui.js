/**
 * SISTEM INFORMASI POSYANDU DIGITAL - DESA SANGLAR
 * File: assets/js/modern-ui.js
 * Ultra-Modern 2026 UI Notification & Dialog Engine (Sonner Glass Toast + Shadcn/Apple Modal)
 */
(function () {
    'use strict';

    const ICONS = {
        success: '<i class="bi bi-check-lg"></i>',
        warning: '<i class="bi bi-exclamation-lg"></i>',
        danger:  '<i class="bi bi-trash3-fill"></i>',
        error:   '<i class="bi bi-x-lg"></i>',
        info:    '<i class="bi bi-info-lg"></i>',
        logout:  '<i class="bi bi-box-arrow-right"></i>'
    };

    function getToastContainer() {
        let container = document.getElementById('mui-toast-stack');
        if (!container) {
            container = document.createElement('div');
            container.id = 'mui-toast-stack';
            container.className = 'mui-toast-stack';
            document.body.appendChild(container);
        }
        return container;
    }

    function showToast(opts) {
        const type     = opts.type || 'info';
        const title    = opts.title || '';
        const message  = opts.message || '';
        const duration = typeof opts.duration === 'number' ? opts.duration : 3800;

        const stack = getToastContainer();
        const toast = document.createElement('div');
        toast.className = `mui-toast mui-toast-${type}`;
        toast.setAttribute('role', 'status');

        toast.innerHTML = `
            <div class="mui-toast-icon mui-icon-${type}">
                ${opts.iconHtml || ICONS[type] || ICONS.info}
            </div>
            <div class="mui-toast-body">
                ${title ? `<div class="mui-toast-title">${title}</div>` : ''}
                ${message ? `<div class="mui-toast-msg">${message}</div>` : ''}
            </div>
            <button type="button" class="mui-toast-close" aria-label="Tutup">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="mui-toast-progress"><span style="animation-duration:${duration}ms;"></span></div>
        `;

        const dismiss = () => {
            if (toast.dataset.closing) return;
            toast.dataset.closing = '1';
            toast.classList.remove('mui-show');
            toast.classList.add('mui-hide');
            setTimeout(() => toast.remove(), 280);
        };

        toast.querySelector('.mui-toast-close').addEventListener('click', dismiss);
        stack.appendChild(toast);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => toast.classList.add('mui-show'));
        });

        if (duration > 0) {
            let timer = setTimeout(dismiss, duration);
            toast.addEventListener('mouseenter', () => clearTimeout(timer));
            toast.addEventListener('mouseleave', () => {
                timer = setTimeout(dismiss, 1800);
            });
        }
        return dismiss;
    }

    function showDialog(opts) {
        return new Promise((resolve) => {
            const type        = opts.type || 'info';
            const title       = opts.title || 'Konfirmasi';
            const message     = opts.message || '';
            const confirmText = opts.confirmText || 'Mengerti';
            const cancelText  = opts.cancelText || 'Batal';
            const showCancel  = opts.showCancel !== false;
            const confirmKind = opts.confirmKind || (type === 'danger' || type === 'logout' ? 'danger' : 'emerald');

            const existing = document.getElementById('mui-dialog-overlay');
            if (existing) existing.remove();

            const overlay = document.createElement('div');
            overlay.id = 'mui-dialog-overlay';
            overlay.className = 'mui-dialog-overlay';

            overlay.innerHTML = `
                <div class="mui-dialog-card" role="dialog" aria-modal="true">
                    <div class="mui-dialog-accent mui-accent-${type}"></div>
                    <div class="mui-dialog-content">
                        <div class="mui-dialog-header">
                            <div class="mui-dialog-icon mui-icon-${type}">
                                ${opts.iconHtml || ICONS[type] || ICONS.info}
                            </div>
                            <div class="mui-dialog-heading">
                                <h5 class="mui-dialog-title">${title}</h5>
                                <div class="mui-dialog-desc">${message}</div>
                            </div>
                            <button type="button" class="mui-dialog-x" aria-label="Tutup">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mui-dialog-footer">
                        ${showCancel ? `<button type="button" class="mui-btn mui-btn-ghost" data-mui-cancel>${cancelText}</button>` : ''}
                        <button type="button" class="mui-btn mui-btn-${confirmKind} btn-shine" data-mui-confirm>${confirmText}</button>
                    </div>
                </div>
            `;

            const close = (confirmed) => {
                document.removeEventListener('keydown', onKey);
                overlay.classList.remove('mui-open');
                setTimeout(() => {
                    overlay.remove();
                    resolve(confirmed);
                }, 220);
            };

            const onKey = (e) => {
                if (e.key === 'Escape') close(false);
                if (e.key === 'Enter') close(true);
            };

            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) close(false);
            });
            overlay.querySelector('.mui-dialog-x').addEventListener('click', () => close(false));
            const cancelBtn = overlay.querySelector('[data-mui-cancel]');
            if (cancelBtn) cancelBtn.addEventListener('click', () => close(false));
            overlay.querySelector('[data-mui-confirm]').addEventListener('click', () => close(true));

            document.addEventListener('keydown', onKey);
            document.body.appendChild(overlay);

            requestAnimationFrame(() => {
                requestAnimationFrame(() => overlay.classList.add('mui-open'));
            });
        });
    }

    window.ModernUI = {
        toast: showToast,
        confirm: (opts) => showDialog(Object.assign({ showCancel: true }, opts)),
        alert: (opts) => showDialog(Object.assign({ showCancel: false }, opts))
    };
})();
