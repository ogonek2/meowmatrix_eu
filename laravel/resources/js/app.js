import './bootstrap';
import { initAnalytics, trackGenerateLead } from './analytics';

document.addEventListener('DOMContentLoaded', () => {
    initAnalytics();
    initMobileNav();
    initCookieBanner();
    initConsultationModal();
    initAjaxForms();
    initBriefWizard();
    initTeamProfileMotion();
    initCountrySwitcher();
    initLanguageSwitcher();
});

function initCountrySwitcher() {
    document.querySelectorAll('[data-country-switcher-select]').forEach((el) => {
        el.addEventListener('change', () => {
            const url = el.value;
            if (url) {
                window.location.href = url;
            }
        });
    });
}

function initLanguageSwitcher() {
    document.querySelectorAll('[data-language-switcher-select]').forEach((el) => {
        el.addEventListener('change', () => {
            const url = el.value;
            if (url) {
                window.location.href = url;
            }
        });
    });
}

function initMobileNav() {
    const header = document.querySelector('[data-site-header]');
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');
    const backdrop = document.querySelector('[data-nav-backdrop]');
    if (!header || !toggle || !panel) return;

    const links = panel.querySelectorAll('a');
    const bar = header.querySelector('.header-bar');
    const desktopNavQuery = window.matchMedia('(min-width: 1024px)');

    const syncHeaderOffset = () => {
        if (! bar) return;
        const height = Math.ceil(bar.getBoundingClientRect().height);
        if (height > 0) {
            document.documentElement.style.setProperty('--site-header-offset', `${height}px`);
        }
    };

    const setOpen = (open) => {
        if (open && desktopNavQuery.matches) {
            open = false;
        }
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
        if (desktopNavQuery.matches) return;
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

    const onViewportChange = () => {
        if (desktopNavQuery.matches) setOpen(false);
        syncHeaderOffset();
    };

    syncHeaderOffset();
    window.addEventListener('resize', onViewportChange, { passive: true });
    if (typeof desktopNavQuery.addEventListener === 'function') {
        desktopNavQuery.addEventListener('change', onViewportChange);
    }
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

function clearFormFieldErrors(form) {
    form.querySelectorAll('[data-error-for]').forEach((el) => {
        el.textContent = '';
        el.hidden = true;
    });
    form.querySelectorAll('.brief-input.is-invalid, .is-invalid').forEach((el) => {
        el.classList.remove('is-invalid');
    });
}

function applyFormFieldErrors(form, errors) {
    if (! errors || typeof errors !== 'object') return;
    Object.entries(errors).forEach(([field, messages]) => {
        const msg = Array.isArray(messages) ? messages[0] : String(messages || '');
        const slot = form.querySelector(`[data-error-for="${field}"]`);
        if (slot) {
            slot.textContent = msg;
            slot.hidden = false;
        }
        const control = form.querySelector(`[name="${field}"]`);
        if (control) {
            control.classList.add('is-invalid');
        }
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
            clearFormFieldErrors(form);
            if (status) {
                status.textContent = 'Sending…';
                status.classList.remove('text-red-400', 'text-emerald-400', 'is-error', 'is-ok');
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
                    if (data.errors) {
                        applyFormFieldErrors(form, data.errors);
                        form.dispatchEvent(new CustomEvent('mm:form-errors', {
                            detail: { errors: data.errors, message: data.message },
                        }));
                    }
                    const firstFieldError = data.errors
                        ? Object.values(data.errors).flat()[0]
                        : null;
                    throw new Error(firstFieldError || data.message || 'Something went wrong. Please try again.');
                }
                if (status) {
                    status.textContent = data.message || 'Saved. We will get back to you soon.';
                    status.classList.add('text-emerald-400', 'is-ok');
                }
                trackGenerateLead(form);
                form.reset();
                form.dispatchEvent(new CustomEvent('mm:form-success', { detail: data }));
            } catch (err) {
                if (status) {
                    status.textContent = err.message || 'Unable to send right now.';
                    status.classList.add('text-red-400', 'is-error');
                }
            } finally {
                if (submit) submit.disabled = false;
            }
        });
    });
}

function initBriefWizard() {
    const root = document.querySelector('[data-brief-wizard]');
    if (! root) return;

    const form = root.querySelector('[data-brief-form]');
    const steps = Array.from(root.querySelectorAll('[data-brief-step]'));
    const indicators = Array.from(root.querySelectorAll('[data-brief-step-indicator]'));
    const progressText = root.querySelector('[data-brief-progress-text]');
    const backBtn = root.querySelector('[data-brief-back]');
    const nextBtn = root.querySelector('[data-brief-next]');
    const submitBtn = root.querySelector('[data-brief-submit]');
    const summary = root.querySelector('[data-brief-summary]');
    const status = form?.querySelector('[data-form-status]');
    if (! form || steps.length === 0) return;

    let current = 0;

    const fieldLabels = {
        name: 'Name',
        email: 'Email',
        phone: 'Phone',
        company: 'Company',
        project_name: 'Project name',
        project_type: 'Project type',
        audience: 'Target audience',
        features: 'Features & scope',
        design_notes: 'Design notes',
        budget: 'Budget',
        timeline: 'Timeline',
        message: 'Anything else',
    };

    const valueOf = (name) => {
        const el = form.elements.namedItem(name);
        if (! el) return '';
        if (el instanceof RadioNodeList) {
            return String(el.value || '').trim();
        }
        if (el instanceof HTMLInputElement && el.type === 'checkbox') {
            return el.checked ? 'Yes' : '';
        }
        return String(el.value || '').trim();
    };

    const renderSummary = () => {
        if (! summary) return;
        const rows = Object.entries(fieldLabels).map(([name, label]) => {
            const value = valueOf(name);
            const display = value
                ? escapeHtml(value)
                : '<span class="brief-summary-empty">Not provided</span>';
            return `<div class="brief-summary-row"><div class="brief-summary-label">${label}</div><div class="brief-summary-value">${display}</div></div>`;
        });
        summary.innerHTML = rows.join('');
    };

    const escapeHtml = (str) =>
        str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

    const clearStepErrors = (stepEl) => {
        stepEl.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.hidden = true;
        });
        stepEl.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
    };

    const validateStep = (index) => {
        const stepEl = steps[index];
        if (! stepEl) return true;
        clearStepErrors(stepEl);
        let ok = true;
        const required = stepEl.querySelectorAll('[required]');
        required.forEach((control) => {
            let valid = true;
            if (control instanceof HTMLInputElement && control.type === 'checkbox') {
                valid = control.checked;
            } else if (control instanceof HTMLInputElement && control.type === 'email') {
                valid = control.value.trim() !== '' && control.checkValidity();
            } else {
                valid = String(control.value || '').trim() !== '';
            }
            if (! valid) {
                ok = false;
                control.classList.add('is-invalid');
                const slot = stepEl.querySelector(`[data-error-for="${control.name}"]`);
                if (slot) {
                    if (control instanceof HTMLInputElement && control.type === 'checkbox') {
                        slot.textContent = 'Please confirm this before sending.';
                    } else if (control instanceof HTMLInputElement && control.type === 'email') {
                        slot.textContent = control.value.trim()
                            ? 'Enter a valid email address.'
                            : 'Email is required.';
                    } else {
                        slot.textContent = 'This field is required.';
                    }
                    slot.hidden = false;
                }
            }
        });
        if (! ok && status) {
            status.textContent = 'Please fix the highlighted fields before continuing.';
            status.classList.add('is-error');
            status.classList.remove('is-ok', 'text-emerald-400');
        } else if (ok && status && status.classList.contains('is-error')) {
            status.textContent = '';
            status.classList.remove('is-error', 'text-red-400');
        }
        return ok;
    };

    const showStep = (index) => {
        current = Math.max(0, Math.min(index, steps.length - 1));
        steps.forEach((step, i) => {
            const active = i === current;
            step.classList.toggle('is-active', active);
            if (active) {
                step.removeAttribute('hidden');
            } else {
                step.setAttribute('hidden', '');
            }
        });
        indicators.forEach((item, i) => {
            item.classList.toggle('is-current', i === current);
            item.classList.toggle('is-done', i < current);
        });
        const title = steps[current]?.getAttribute('data-brief-step-title') || '';
        if (progressText) {
            const format =
                root.getAttribute('data-brief-progress-format') ||
                'Step :current of :total — :title';
            const rendered = format
                .replace(':current', String(current + 1))
                .replace(':total', String(steps.length))
                .replace(':title', title);
            progressText.textContent = title ? rendered : rendered.replace(/\s*—\s*$/, '');
        }
        if (backBtn) backBtn.hidden = current === 0;
        if (nextBtn) nextBtn.hidden = current === steps.length - 1;
        if (submitBtn) submitBtn.hidden = current !== steps.length - 1;
        if (current === steps.length - 1) {
            renderSummary();
        }
        const focusTarget = steps[current]?.querySelector('input, select, textarea, button');
        if (focusTarget instanceof HTMLElement) {
            window.setTimeout(() => focusTarget.focus({ preventScroll: true }), 30);
        }
        root.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };

    const goToFieldStep = (fieldName) => {
        const control = form.querySelector(`[name="${fieldName}"]`);
        if (! control) return;
        const stepEl = control.closest('[data-brief-step]');
        if (! stepEl) return;
        const idx = steps.indexOf(stepEl);
        if (idx >= 0) showStep(idx);
    };

    backBtn?.addEventListener('click', () => {
        showStep(current - 1);
    });

    nextBtn?.addEventListener('click', () => {
        if (! validateStep(current)) {
            const firstInvalid = steps[current]?.querySelector('.is-invalid');
            if (firstInvalid instanceof HTMLElement) firstInvalid.focus();
            return;
        }
        showStep(current + 1);
    });

    // Validate the last step before the shared ajax handler runs
    form.addEventListener(
        'submit',
        (e) => {
            if (current !== steps.length - 1) {
                e.preventDefault();
                e.stopImmediatePropagation();
                nextBtn?.click();
                return;
            }
            if (! validateStep(current)) {
                e.preventDefault();
                e.stopImmediatePropagation();
                const firstInvalid = steps[current]?.querySelector('.is-invalid');
                if (firstInvalid instanceof HTMLElement) firstInvalid.focus();
            }
        },
        true
    );

    form.addEventListener('mm:form-errors', (e) => {
        const errors = e.detail?.errors || {};
        const firstKey = Object.keys(errors)[0];
        if (firstKey) goToFieldStep(firstKey);
    });

    form.addEventListener('mm:form-success', () => {
        showStep(0);
        if (summary) summary.innerHTML = '';
    });

    // Block accidental Enter-submit on intermediate steps
    form.addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        const target = e.target;
        if (target instanceof HTMLTextAreaElement) return;
        if (current < steps.length - 1) {
            e.preventDefault();
            nextBtn?.click();
        }
    });

    showStep(0);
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
