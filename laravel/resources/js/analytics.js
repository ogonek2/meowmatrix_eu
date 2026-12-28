/**
 * GA4 loader for the public site only.
 * - Requires meta[name="mm-ga-id"] (from GA_MEASUREMENT_ID / meowmatrix.analytics.ga_id)
 * - Loads gtag only when mm_cookie_consent=accepted (or mm:cookies-accepted)
 * - Consent Mode v2: advertising stays denied; analytics_storage granted after accept
 * - Never sends form field values / PII
 */

const COOKIE_NAME = 'mm_cookie_consent';

function readCookie(name) {
    const parts = `; ${document.cookie}`.split(`; ${name}=`);
    if (parts.length < 2) return null;
    return decodeURIComponent(parts.pop().split(';').shift() || '') || null;
}

function consentState() {
    const fromDom = document.body?.dataset?.mmCookies;
    if (fromDom === 'accepted' || fromDom === 'rejected') {
        return fromDom;
    }
    const fromCookie = readCookie(COOKIE_NAME);
    if (fromCookie === 'accepted' || fromCookie === 'rejected') {
        return fromCookie;
    }
    return null;
}

function measurementId() {
    const meta = document.querySelector('meta[name="mm-ga-id"]');
    const id = meta?.getAttribute('content')?.trim();
    return id || '';
}

function ensureDataLayer() {
    window.dataLayer = window.dataLayer || [];
    if (typeof window.gtag !== 'function') {
        window.gtag = function gtag() {
            window.dataLayer.push(arguments);
        };
    }
}

/** Default Consent Mode v2 — call before any gtag config / script load. */
export function initConsentDefaults() {
    if (! measurementId()) return;
    ensureDataLayer();
    window.gtag('consent', 'default', {
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
        analytics_storage: 'denied',
        wait_for_update: 500,
    });
}

function loadGtagScript(id) {
    if (document.querySelector(`script[data-mm-ga-src="${id}"]`)) {
        return;
    }
    const script = document.createElement('script');
    script.async = true;
    script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(id)}`;
    script.dataset.mmGaSrc = id;
    document.head.appendChild(script);
}

export function enableAnalytics() {
    const id = measurementId();
    if (! id) return;
    if (window.__mmGaLoaded === id) return;

    ensureDataLayer();
    window.gtag('consent', 'update', {
        analytics_storage: 'granted',
        // Advertising remains denied (Consent Mode v2)
        ad_storage: 'denied',
        ad_user_data: 'denied',
        ad_personalization: 'denied',
    });

    loadGtagScript(id);
    window.gtag('js', new Date());
    window.gtag('config', id, {
        anonymize_ip: true,
        send_page_view: true,
    });
    window.__mmGaLoaded = id;
}

export function initAnalytics() {
    const id = measurementId();
    if (! id) return;

    initConsentDefaults();

    if (consentState() === 'accepted') {
        enableAnalytics();
    }

    window.addEventListener('mm:cookies-accepted', () => {
        document.body.dataset.mmCookies = 'accepted';
        enableAnalytics();
    });
}

/**
 * Fire generate_lead after a successful public form submit — no personal data.
 * @param {HTMLFormElement} form
 */
export function trackGenerateLead(form) {
    if (typeof window.gtag !== 'function' || ! window.__mmGaLoaded) return;
    if (! (form instanceof HTMLFormElement)) return;

    let formType = 'inquiry';
    try {
        const path = new URL(form.action, window.location.origin).pathname;
        if (path.includes('/callback')) formType = 'callback';
        else if (path.includes('/brief')) formType = 'brief';
        else if (path.includes('/consultation')) formType = 'consultation';
    } catch {
        // keep default
    }

    window.gtag('event', 'generate_lead', {
        form_type: formType,
        // Do not attach name, email, phone, or message
    });
}
