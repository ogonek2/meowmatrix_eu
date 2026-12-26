<div class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4 backdrop-blur-sm data-[open]:flex" data-consult-modal>
    <div class="panel w-full max-w-lg" role="dialog" aria-modal="true" aria-labelledby="consult-title">
        <div class="mb-4 flex items-start justify-between gap-4">
            <div>
                <p class="eyebrow">Consultation</p>
                <h2 id="consult-title" class="mt-2 text-2xl font-semibold text-white">Book a 20-minute intro call</h2>
            </div>
            <button type="button" class="text-mist-300 hover:text-white" data-consult-close aria-label="Close">✕</button>
        </div>
        <form action="{{ route('consultation.store') }}" method="post" data-ajax-form class="space-y-3">
            @csrf
            <input type="hidden" name="page_url" value="{{ url()->current() }}">
            {{-- Honeypots: obscure names to avoid autofill traps --}}
            <div class="hidden" aria-hidden="true">
                <label>Website URL<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label>
                <label>Fax<input type="text" name="fax_number" tabindex="-1" autocomplete="off"></label>
            </div>
            <div>
                <label class="admin-label text-mist-300" for="c-name">Name *</label>
                <input id="c-name" name="name" required class="admin-input bg-ink-800 text-white border-white/10" maxlength="120">
            </div>
            <div>
                <label class="admin-label text-mist-300" for="c-email">Email *</label>
                <input id="c-email" type="email" name="email" required class="admin-input bg-ink-800 text-white border-white/10" maxlength="190">
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label class="admin-label text-mist-300" for="c-phone">Phone</label>
                    <input id="c-phone" name="phone" class="admin-input bg-ink-800 text-white border-white/10" maxlength="60">
                </div>
                <div>
                    <label class="admin-label text-mist-300" for="c-company">Company</label>
                    <input id="c-company" name="company" class="admin-input bg-ink-800 text-white border-white/10" maxlength="190">
                </div>
            </div>
            <div>
                <label class="admin-label text-mist-300" for="c-interest">Interest</label>
                <input id="c-interest" name="interest" class="admin-input bg-ink-800 text-white border-white/10" maxlength="190" placeholder="E-commerce, SaaS, redesign…">
            </div>
            <div>
                <label class="admin-label text-mist-300" for="c-message">Message</label>
                <textarea id="c-message" name="message" rows="3" class="admin-input bg-ink-800 text-white border-white/10" maxlength="5000"></textarea>
            </div>
            <label class="flex items-start gap-2 text-sm text-mist-300">
                <input type="checkbox" name="consent_privacy" value="1" required class="mt-1">
                <span>I agree to the processing of my data as described in the <a href="{{ route('privacy') }}" class="text-sky-400 underline">privacy policy</a>. *</span>
            </label>
            <label class="flex items-start gap-2 text-sm text-mist-300">
                <input type="checkbox" name="consent_marketing" value="1" class="mt-1">
                <span>Optional: send me occasional product updates by email.</span>
            </label>
            <p class="text-sm" data-form-status></p>
            <button type="submit" class="btn-primary w-full">Send request</button>
        </form>
    </div>
</div>
