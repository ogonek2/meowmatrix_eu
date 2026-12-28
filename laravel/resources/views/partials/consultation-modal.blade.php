<div
    class="consult-overlay fixed inset-0 z-50 hidden"
    data-consult-modal
>
    <div
        class="consult-dialog panel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="consult-title"
    >
        <div class="consult-dialog-head">
            <h2 id="consult-title" class="consult-title">{{ __('Contact us') }}</h2>
            <button type="button" class="consult-close" data-consult-close aria-label="{{ __('Close') }}">✕</button>
        </div>

        <form action="{{ route('consultation.store') }}" method="post" data-ajax-form class="consult-form">
            @csrf
            <input type="hidden" name="page_url" value="{{ url()->current() }}">
            <input type="hidden" name="consent_privacy" value="1">
            <div class="hidden" aria-hidden="true">
                <label>Website URL<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label>
                <label>Fax<input type="text" name="fax_number" tabindex="-1" autocomplete="off"></label>
            </div>

            <label class="consult-label" for="c-email">{{ __('Email') }}</label>
            <input id="c-email" type="email" name="email" required autocomplete="email" inputmode="email" class="site-input consult-input" maxlength="190" placeholder="{{ __('you@company.com') }}">

            <label class="consult-label" for="c-message">{{ __('Message') }} <span class="consult-optional">{{ __('(optional)') }}</span></label>
            <textarea id="c-message" name="message" rows="2" class="site-input consult-input consult-message" maxlength="1000" placeholder="{{ __('What should we help with?') }}"></textarea>

            <p class="consult-legal">
                {{ __('By sending, you agree to our') }}
                <a href="{{ locale_route('privacy') }}" class="text-accent underline">{{ __('privacy policy') }}</a>.
            </p>

            <p class="consult-status text-sm" data-form-status></p>
            <button type="submit" class="btn-primary consult-btn consult-submit">{{ __('Send') }}</button>
        </form>
    </div>
</div>