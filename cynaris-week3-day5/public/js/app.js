(() => {
    'use strict';

    // Mobile navigation toggle
    const navToggle = document.getElementById('navToggle');
    const primaryNav = document.getElementById('primaryNav');

    if (navToggle && primaryNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Dismiss flash notifications
    document.querySelectorAll('[data-dismiss-flash]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('[data-flash]');
            if (alert) {
                alert.remove();
            }
        });
    });

    // Live character counters for create/edit forms
    document.querySelectorAll('[data-counter-for]').forEach((counter) => {
        const inputId = counter.getAttribute('data-counter-for');
        const max = Number(counter.getAttribute('data-max') || 0);
        const input = inputId ? document.getElementById(inputId) : null;

        if (!input || !max) {
            return;
        }

        const updateCount = () => {
            const length = input.value.length;
            counter.textContent = `${length} / ${max}`;
            counter.classList.toggle('is-over', length > max);
        };

        input.addEventListener('input', updateCount);
        updateCount();
    });

    // Accessible delete confirmation modal
    const modal = document.getElementById('deleteModal');
    const titleSpan = document.getElementById('deletePostTitle');
    const cancelBtn = document.getElementById('cancelDeleteBtn');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    let pendingForm = null;

    document.querySelectorAll('[data-delete-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();
            const postTitle = form.dataset.postTitle || 'this post';

            if (modal && typeof modal.showModal === 'function') {
                pendingForm = form;
                if (titleSpan) {
                    titleSpan.textContent = `"${postTitle}"`;
                }
                modal.showModal();
                return;
            }

            // Fallback when HTMLDialogElement is unavailable
            if (window.confirm(`Are you sure you want to delete "${postTitle}"?`)) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    });

    if (modal && cancelBtn && confirmBtn) {
        cancelBtn.addEventListener('click', () => {
            pendingForm = null;
            modal.close();
        });

        confirmBtn.addEventListener('click', () => {
            if (pendingForm) {
                pendingForm.dataset.confirmed = 'true';
                const formToSubmit = pendingForm;
                pendingForm = null;
                modal.close();
                formToSubmit.submit();
            }
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                pendingForm = null;
                modal.close();
            }
        });
    }
})();
