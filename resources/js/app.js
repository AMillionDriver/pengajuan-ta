// Password visibility toggle (Login)
const togglePasswordBtn = document.getElementById('toggle-password');
const passwordInput = document.getElementById('password');

if (togglePasswordBtn && passwordInput) {
    const eyeOpen = togglePasswordBtn.querySelector('[data-eye-open]');
    const eyeClosed = togglePasswordBtn.querySelector('[data-eye-closed]');

    togglePasswordBtn.addEventListener('click', () => {
        const isHidden = passwordInput.type === 'password';
        passwordInput.type = isHidden ? 'text' : 'password';
        togglePasswordBtn.setAttribute('aria-pressed', String(isHidden));
        togglePasswordBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');

        eyeOpen?.classList.toggle('hidden', isHidden);
        eyeClosed?.classList.toggle('hidden', !isHidden);
    });
}

// Prevent double submit on login, pengajuan, and logout forms
document.querySelectorAll('[data-login-form], [data-pengajuan-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const submitBtn = form.querySelector('[data-submit-btn]');
        if (submitBtn && form.checkValidity()) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memproses...';
        }
    });
});

document.querySelectorAll('[data-logout-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const logoutBtn = form.querySelector('[data-logout-btn]');
        if (logoutBtn) {
            logoutBtn.disabled = true;
        }
    });
});

// Live 5-minute delete countdown
const countdownElements = document.querySelectorAll('[data-delete-countdown]');
if (countdownElements.length > 0) {
    const updateCountdowns = () => {
        const now = Date.now();
        let activeCount = 0;

        countdownElements.forEach((el) => {
            const deadline = Date.parse(el.dataset.deadline || '');
            const valueEl = el.querySelector('[data-countdown-value]');
            const expiredTargetId = el.dataset.expiredTarget;

            if (Number.isNaN(deadline)) {
                return;
            }

            const remainingSeconds = Math.max(0, Math.floor((deadline - now) / 1000));

            if (remainingSeconds <= 0) {
                el.textContent = 'Batas waktu hapus (5 menit) sudah lewat.';
                el.classList.remove('text-indigo-700', 'font-medium');
                el.classList.add('text-slate-500');

                if (expiredTargetId) {
                    const target = document.getElementById(expiredTargetId);
                    target?.remove();
                }
                return;
            }

            activeCount += 1;
            const mins = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
            const secs = String(remainingSeconds % 60).padStart(2, '0');
            if (valueEl) {
                valueEl.textContent = `${mins}:${secs}`;
            }
        });

        if (activeCount === 0) {
            clearInterval(timer);
        }
    };

    const timer = window.setInterval(updateCountdowns, 1000);
    updateCountdowns();
}

// Native confirmation dialog for deleting a pengajuan TA
const confirmDialog = document.getElementById('confirm-delete-dialog');
const confirmJudulEl = document.getElementById('confirm-delete-judul');
const confirmCancelBtn = document.getElementById('confirm-delete-cancel');
const confirmSubmitBtn = document.getElementById('confirm-delete-submit');
let pendingDeleteForm = null;

if (confirmDialog && typeof confirmDialog.showModal === 'function') {
    document.querySelectorAll('[data-delete-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            pendingDeleteForm = form;
            if (confirmJudulEl) {
                confirmJudulEl.textContent = `"${form.dataset.judul || 'ini'}"`;
            }
            confirmDialog.showModal();
        });
    });

    confirmCancelBtn?.addEventListener('click', () => {
        pendingDeleteForm = null;
        confirmDialog.close();
    });

    confirmSubmitBtn?.addEventListener('click', () => {
        if (!pendingDeleteForm) {
            confirmDialog.close();
            return;
        }
        const formToSubmit = pendingDeleteForm;
        pendingDeleteForm = null;
        confirmSubmitBtn.disabled = true;
        confirmSubmitBtn.textContent = 'Menghapus...';
        formToSubmit.submit();
    });

    confirmDialog.addEventListener('click', (event) => {
        if (event.target === confirmDialog) {
            pendingDeleteForm = null;
            confirmDialog.close();
        }
    });
}
