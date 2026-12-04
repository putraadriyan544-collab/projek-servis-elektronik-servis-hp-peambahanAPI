

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

function initFormConfirmation() {
    let pendingForm = null;
    let modal = null;

    const variantStyles = {
        danger: {
            iconWrap: 'bg-error-container text-error',
            button: 'bg-error text-on-error',
            icon: 'warning',
        },
        warning: {
            iconWrap: 'bg-warning-container text-warning',
            button: 'bg-warning text-on-warning',
            icon: 'warning',
        },
        primary: {
            iconWrap: 'bg-secondary-container text-primary',
            button: 'bg-primary text-on-primary',
            icon: 'info',
        },
        logout: {
            iconWrap: 'bg-error-container text-error',
            button: 'bg-error text-on-error',
            icon: 'logout',
        },
    };

    function closeModal() {
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        pendingForm = null;
    }

    function ensureModal() {
        if (modal) {
            return modal;
        }

        modal = document.createElement('div');
        modal.id = 'logout-confirm-modal';
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
        modal.setAttribute('aria-labelledby', 'action-confirm-title');
        modal.className = 'fixed inset-0 z-[60] hidden items-center justify-center bg-black/40 px-4';
        // Template statis; semua teks dinamis diisi via .textContent di bawah untuk mencegah DOM-XSS.
        modal.innerHTML = `
            <div class="w-full max-w-sm rounded-xl bg-white border border-outline-variant p-6 shadow-lg flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <span data-confirm-icon-wrap class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center shrink-0">
                        <span data-confirm-icon class="material-symbols-outlined text-xl" aria-hidden="true">logout</span>
                    </span>
                    <div>
                        <h2 id="action-confirm-title" data-confirm-title class="text-base font-bold text-on-surface">Konfirmasi</h2>
                        <p data-confirm-message class="mt-1 text-sm text-on-surface-variant"></p>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button" data-confirm-cancel class="px-4 py-2 rounded-lg border border-outline-variant bg-white text-xs font-semibold text-on-surface hover:bg-surface-low">
                        Batal
                    </button>
                    <button type="button" data-confirm-submit class="px-4 py-2 rounded-lg bg-error text-on-error text-xs font-semibold hover:opacity-95">
                        Ya, Lanjutkan
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        modal.querySelector('[data-confirm-cancel]').addEventListener('click', closeModal);

        modal.querySelector('[data-confirm-submit]').addEventListener('click', function () {
            if (!pendingForm) {
                closeModal();
                return;
            }
            const formToSubmit = pendingForm;
            formToSubmit.dataset.actionConfirmed = 'true';
            closeModal();
            formToSubmit.submit();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        return modal;
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        const isLogoutForm = form.matches('form[data-confirm-logout], form[action$="/logout"]');
        const hasActionConfirm = form.matches('form[data-confirm-message]');

        if (event.defaultPrevented || (!isLogoutForm && !hasActionConfirm) || form.dataset.actionConfirmed === 'true') {
            return;
        }

        event.preventDefault();
        pendingForm = form;
        const dialog = ensureModal();

        const titleEl = dialog.querySelector('[data-confirm-title]');
        const msgEl = dialog.querySelector('[data-confirm-message]');
        const confirmBtn = dialog.querySelector('[data-confirm-submit]');
        const iconWrap = dialog.querySelector('[data-confirm-icon-wrap]');
        const iconEl = dialog.querySelector('[data-confirm-icon]');

        const variantKey = isLogoutForm ? 'logout' : (form.dataset.confirmVariant || 'danger');
        const style = variantStyles[variantKey] || variantStyles.danger;

        if (titleEl) {
            titleEl.textContent = isLogoutForm
                ? 'Konfirmasi Keluar Akun'
                : (form.dataset.confirmTitle || 'Konfirmasi Aksi');
        }
        if (msgEl) {
            msgEl.textContent = isLogoutForm
                ? 'Apakah Anda yakin ingin keluar dari akun Anda sekarang?'
                : (form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan tindakan ini?');
        }
        if (confirmBtn) {
            confirmBtn.textContent = isLogoutForm
                ? 'Ya, Keluar'
                : (form.dataset.confirmButton || 'Ya, Lanjutkan');
            confirmBtn.className = `px-4 py-2 rounded-lg text-xs font-semibold hover:opacity-95 ${style.button}`;
        }
        if (iconWrap) {
            iconWrap.className = `w-10 h-10 rounded-full flex items-center justify-center shrink-0 ${style.iconWrap}`;
        }
        if (iconEl) {
            iconEl.textContent = style.icon;
        }

        dialog.classList.remove('hidden');
        dialog.classList.add('flex');

        const cancelBtn = dialog.querySelector('[data-confirm-cancel]');
        if (cancelBtn) {
            cancelBtn.focus();
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFormConfirmation);
} else {
    initFormConfirmation();
}
