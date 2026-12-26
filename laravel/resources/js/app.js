import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initCookieBanner();
    initConsultationModal();
    initAjaxForms();
    initTeamProfileMotion();
});

function initMobileNav() {
    const header = document.querySelector('[data-site-header]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');
    const backdrop = document.querySelector('[data-nav-backdrop]');
    if (!header || !toggle || !panel) return;

    const links = panel.querySelectorAll('a');
    const bar = header.querySelector('.header-bar');

    const syncHeaderOffset = () => {
        if (! bar) return;
        const height = Math.ceil(bar.getBoundingClientRect().height);
        if (height > 0) {
            document.documentElement.style.setProperty('--site-header-offset', `${height}px`);
        }
    };

    const setOpen = (open) => {
        header.classList.toggle('is-nav-open', open);
        document.body.classList.toggle('is-nav-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        if (open) {
            panel.removeAttribute('hidden');
            backdrop?.removeAttribute('hidden');
        } else {
            panel.setAttribute('hidden', '');
            backdrop?.setAttribute('hidden', '');
        }
        syncHeaderOffset();
    };

    const isOpen = () => toggle.getAttribute('aria-expanded') === 'true';

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        setOpen(! isOpen());
    });

    backdrop?.addEventListener('click', () => setOpen(false));

    links.forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen()) {
            setOpen(false);
            toggle.focus();
        }
    });

    document.addEventListener('click', (e) => {
        if (! isOpen()) return;
        const target = e.target;
        if (!(target instanceof Node)) return;
        if (header.contains(target) || backdrop?.contains(target)) return;
        setOpen(false);
    });

    syncHeaderOffset();
    window.addEventListener('resize', syncHeaderOffset);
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

function initTeamProfileMotion() {
    const page = document.querySelector('[data-team-profile]');
    if (! page) return;

    const reveals = page.querySelectorAll('.team-profile-reveal');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const showReveals = () => {
        reveals.forEach((el) => el.classList.add('is-visible'));
    };

    if (reduceMotion.matches || ! ('IntersectionObserver' in window)) {
        showReveals();
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
        );
        reveals.forEach((el) => observer.observe(el));
    }

    const bg = page.querySelector('[data-parallax-bg]');
    const portrait = page.querySelector('[data-parallax-portrait]');
    const ghost = page.querySelector('[data-parallax-ghost]');
    const copy = page.querySelector('[data-parallax-copy]');
    if (! bg && ! portrait && ! ghost && ! copy) return;

    const desktopQuery = window.matchMedia('(min-width: 900px)');
    let ticking = false;

    const clearParallax = () => {
        [bg, portrait, ghost, copy].forEach((el) => {
            if (el) el.style.transform = '';
        });
    };

    const updateParallax = () => {
        ticking = false;
        if (reduceMotion.matches || ! desktopQuery.matches) {
            clearParallax();
            return;
        }

        const rect = page.getBoundingClientRect();
        const view = window.innerHeight || 1;
        // 0 near top of page in view → 1 as section scrolls through
        const progress = Math.min(1, Math.max(0, -rect.top / (rect.height + view)));

        if (bg) {
            bg.style.transform = `translate3d(0, ${progress * 56}px, 0)`;
        }
        if (ghost) {
            ghost.style.transform = `translate3d(${progress * -24}px, ${progress * 36}px, 0)`;
        }
        if (portrait) {
            portrait.style.transform = `translate3d(0, ${progress * -22}px, 0)`;
        }
        if (copy) {
            copy.style.transform = `translate3d(0, ${progress * 14}px, 0)`;
        }
    };

    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(updateParallax);
    };

    const syncListeners = () => {
        if (reduceMotion.matches || ! desktopQuery.matches) {
            clearParallax();
            return;
        }
        updateParallax();
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', syncListeners, { passive: true });
    if (typeof desktopQuery.addEventListener === 'function') {
        desktopQuery.addEventListener('change', syncListeners);
        reduceMotion.addEventListener('change', syncListeners);
    }
    syncListeners();
}
