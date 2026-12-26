import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initCookieBanner();
    initConsultationModal();
    initAjaxForms();
});

function initMobileNav() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');
    if (!toggle || !panel) return;

    toggle.addEventListener('click', () => {
        panel.classList.toggle('hidden');
    });
}

function initCookieBanner() {
    const banner = document.querySelector('[data-cookie-banner]');
    if (!banner) return;

    banner.querySelectorAll('[data-cookie-choice]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const choice = btn.getAttribute('data-cookie-choice');
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            try {
                await fetch('/cookie-consent', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        Accept: 'application/json',
                    },
                    body: JSON.stringify({ choice }),
                });
            } catch (e) {
                // still hide banner; preference can be retried
            }
            banner.remove();
            if (choice === 'accepted') {
                window.dispatchEvent(new CustomEvent('mm:cookies-accepted'));
            }
        });
    });
}

function initConsultationModal() {
    const modal = document.querySelector('[data-consult-modal]');
    if (!modal) return;
    const openers = document.querySelectorAll('[data-consult-open]');
    const closers = modal.querySelectorAll('[data-consult-close]');

    const open = () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        const email = modal.querySelector('#c-email');
        if (email instanceof HTMLElement) {
            window.setTimeout(() => email.focus(), 40);
        }
    };
    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    openers.forEach((el) => el.addEventListener('click', open));
    closers.forEach((el) => el.addEventListener('click', close));
    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && ! modal.classList.contains('hidden')) close();
    });
}

function initAjaxForms() {
    document.querySelectorAll('form[data-ajax-form]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const status = form.querySelector('[data-form-status]');
            const submit = form.querySelector('[type="submit"]');
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            const body = new FormData(form);

            if (submit) submit.disabled = true;
            if (status) {
                status.textContent = 'Sending…';
                status.classList.remove('text-red-400', 'text-emerald-400');
            }

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        Accept: 'application/json',
                    },
                    body,
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(data.message || 'Something went wrong. Please try again.');
                }
                if (status) {
                    status.textContent = data.message || 'Saved. We will get back to you soon.';
                    status.classList.add('text-emerald-400');
                }
                form.reset();
            } catch (err) {
                if (status) {
                    status.textContent = err.message || 'Unable to send right now.';
                    status.classList.add('text-red-400');
                }
            } finally {
                if (submit) submit.disabled = false;
            }
        });
    });
}
