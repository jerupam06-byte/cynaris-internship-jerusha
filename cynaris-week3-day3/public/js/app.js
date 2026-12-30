document.addEventListener('DOMContentLoaded', () => {
    // Mobile navigation toggle
    const navToggle = document.getElementById('nav-toggle');
    const primaryNav = document.getElementById('primary-nav');

    if (navToggle && primaryNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && primaryNav.classList.contains('is-open')) {
                primaryNav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
                navToggle.focus();
            }
        });
    }

    // Dismissible flash alert banners
    document.querySelectorAll('[data-dismissible] .alert-close').forEach((button) => {
        button.addEventListener('click', () => {
            const alert = button.closest('[data-dismissible]');
            if (alert) {
                alert.remove();
            }
        });
    });

    // Live character counter on contact message textarea
    const messageInput = document.getElementById('message');
    const counter = document.getElementById('message-counter');

    if (messageInput && counter) {
        const maxLength = Number(messageInput.getAttribute('maxlength')) || 1000;
        const updateCounter = () => {
            const count = messageInput.value.length;
            counter.textContent = `${count} / ${maxLength}`;
        };

        updateCounter();
        messageInput.addEventListener('input', updateCounter);

        const form = messageInput.closest('form');
        if (form) {
            form.addEventListener('reset', () => {
                window.setTimeout(updateCounter, 0);
            });
        }
    }

    // Generic live character counter for fields using data-target and data-max
    document.querySelectorAll('.char-counter[data-target]').forEach((el) => {
        const target = document.getElementById(el.dataset.target);
        if (!target) {
            return;
        }
        const maxLength = Number(el.dataset.max || target.getAttribute('maxlength')) || 2000;
        const update = () => {
            el.textContent = `${target.value.length} / ${maxLength}`;
        };
        update();
        target.addEventListener('input', update);
    });
});
