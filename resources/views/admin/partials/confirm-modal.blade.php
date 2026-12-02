<style>
    .admin-modal-backdrop {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(5, 7, 12, 0.78);
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.16s ease, visibility 0.16s ease;
    }

    .admin-modal-backdrop.is-open {
        opacity: 1;
        visibility: visible;
    }

    .admin-modal-dialog {
        width: 100%;
        max-width: 460px;
        background: #141722;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.55);
        overflow: hidden;
        transform: translateY(8px) scale(0.98);
        transition: transform 0.16s ease;
    }

    .admin-modal-backdrop.is-open .admin-modal-dialog {
        transform: translateY(0) scale(1);
    }

    .admin-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.35rem 0.75rem 1.35rem;
    }

    .admin-modal-title-group {
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
    }

    .admin-modal-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .admin-modal-icon--accent {
        background: rgba(249, 115, 22, 0.16);
        border: 1px solid rgba(249, 115, 22, 0.35);
        color: #fb923c;
    }

    .admin-modal-icon--danger {
        background: rgba(239, 68, 68, 0.16);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #f87171;
    }

    .admin-modal-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #f8fafc;
        line-height: 1.35;
    }

    .admin-modal-subtitle {
        margin: 0.25rem 0 0 0;
        font-size: 0.78rem;
        color: #94a3b8;
    }

    .admin-modal-close {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 8px;
        border: 1px solid transparent;
        background: transparent;
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .admin-modal-close:hover {
        background: rgba(255, 255, 255, 0.06);
        color: #f8fafc;
    }

    .admin-modal-close:focus-visible,
    .admin-modal-btn:focus-visible {
        outline: 2px solid #f97316;
        outline-offset: 2px;
    }

    .admin-modal-body {
        padding: 0.5rem 1.35rem 1.25rem 1.35rem;
        color: #cbd5e1;
        font-size: 0.875rem;
        line-height: 1.6;
    }

    .admin-modal-note {
        margin-top: 0.85rem;
        padding: 0.75rem 0.9rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        font-size: 0.8rem;
        color: #cbd5e1;
        line-height: 1.5;
    }

    .admin-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.65rem;
        padding: 0.95rem 1.35rem;
        background: #0f111a;
        border-top: 1px solid rgba(255, 255, 255, 0.07);
    }

    .admin-modal-btn {
        min-height: 44px;
        padding: 0.6rem 1.15rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        transition: background-color 0.15s ease, border-color 0.15s ease, opacity 0.15s ease;
    }

    .admin-modal-btn:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .admin-modal-btn--cancel {
        background: #1a1e2e;
        border-color: rgba(255, 255, 255, 0.12);
        color: #e2e8f0;
    }

    .admin-modal-btn--cancel:hover:not(:disabled) {
        background: #23283d;
        border-color: rgba(255, 255, 255, 0.22);
    }

    .admin-modal-btn--accent {
        background: #ea580c;
        color: #ffffff;
    }

    .admin-modal-btn--accent:hover:not(:disabled) {
        background: #c2410c;
    }

    .admin-modal-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .admin-modal-btn--danger:hover:not(:disabled) {
        background: #b91c1c;
    }

    @media (prefers-reduced-motion: reduce) {
        .admin-modal-backdrop,
        .admin-modal-dialog {
            transition: none;
        }
    }
</style>

<div
    id="adminConfirmModal"
    class="admin-modal-backdrop"
    role="dialog"
    aria-modal="true"
    aria-labelledby="adminConfirmTitle"
    aria-describedby="adminConfirmMessage"
    aria-hidden="true"
>
    <div class="admin-modal-dialog" role="document">
        <div class="admin-modal-header">
            <div class="admin-modal-title-group">
                <div id="adminConfirmIcon" class="admin-modal-icon admin-modal-icon--accent" aria-hidden="true">
                    <svg id="adminConfirmIconSync" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="23 4 23 10 17 10"></polyline>
                        <polyline points="1 20 1 14 7 14"></polyline>
                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                    </svg>
                    <svg id="adminConfirmIconDanger" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: none;">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                </div>
                <div>
                    <h2 id="adminConfirmTitle" class="admin-modal-title">Konfirmasi Tindakan</h2>
                    <p id="adminConfirmSubtitle" class="admin-modal-subtitle">Panel Kontrol Administrator</p>
                </div>
            </div>
            <button type="button" id="adminConfirmClose" class="admin-modal-close" aria-label="Tutup dialog">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="admin-modal-body">
            <p id="adminConfirmMessage" style="margin: 0;"></p>
            <div id="adminConfirmNote" class="admin-modal-note" style="display: none;"></div>
        </div>

        <div class="admin-modal-footer">
            <button type="button" id="adminConfirmCancel" class="admin-modal-btn admin-modal-btn--cancel">
                Batal
            </button>
            <button type="button" id="adminConfirmProceed" class="admin-modal-btn admin-modal-btn--accent">
                Lanjutkan
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('adminConfirmModal');
    if (!modal || modal.dataset.bound === '1') return;
    modal.dataset.bound = '1';

    const titleEl = document.getElementById('adminConfirmTitle');
    const subtitleEl = document.getElementById('adminConfirmSubtitle');
    const messageEl = document.getElementById('adminConfirmMessage');
    const noteEl = document.getElementById('adminConfirmNote');
    const iconBox = document.getElementById('adminConfirmIcon');
    const iconSync = document.getElementById('adminConfirmIconSync');
    const iconDanger = document.getElementById('adminConfirmIconDanger');
    const closeBtn = document.getElementById('adminConfirmClose');
    const cancelBtn = document.getElementById('adminConfirmCancel');
    const proceedBtn = document.getElementById('adminConfirmProceed');

    let pendingForm = null;
    let lastFocused = null;
    let isSubmitting = false;

    function openModal(form) {
        pendingForm = form;
        isSubmitting = false;
        lastFocused = document.activeElement;

        const variant = form.dataset.confirmVariant === 'danger' ? 'danger' : 'accent';
        titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
        subtitleEl.textContent = form.dataset.confirmSubtitle || 'Panel Kontrol Administrator';
        messageEl.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';

        if (form.dataset.confirmNote) {
            noteEl.textContent = form.dataset.confirmNote;
            noteEl.style.display = 'block';
        } else {
            noteEl.textContent = '';
            noteEl.style.display = 'none';
        }

        iconBox.className = 'admin-modal-icon admin-modal-icon--' + variant;
        iconSync.style.display = variant === 'accent' ? 'block' : 'none';
        iconDanger.style.display = variant === 'danger' ? 'block' : 'none';

        proceedBtn.className = 'admin-modal-btn admin-modal-btn--' + variant;
        proceedBtn.textContent = form.dataset.confirmButton || 'Lanjutkan';
        proceedBtn.disabled = false;
        cancelBtn.disabled = false;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        window.setTimeout(function () {
            cancelBtn.focus();
        }, 20);
    }

    function closeModal() {
        if (isSubmitting) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        pendingForm = null;
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!form || !form.matches('form[data-confirm-modal]')) return;
        if (form.dataset.confirmed === '1') return;

        event.preventDefault();
        if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
            return;
        }
        openModal(form);
    });

    proceedBtn.addEventListener('click', function () {
        if (!pendingForm || isSubmitting) return;
        isSubmitting = true;
        proceedBtn.disabled = true;
        cancelBtn.disabled = true;
        proceedBtn.textContent = pendingForm.dataset.confirmLoading || 'Memproses...';
        pendingForm.dataset.confirmed = '1';
        pendingForm.submit();
    });

    cancelBtn.addEventListener('click', closeModal);
    closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
})();
</script>
