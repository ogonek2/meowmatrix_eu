@php
    $instance = $instance ?? 'main';
    $headline = $headline ?? __('Get a quick callback');
    $subcopy = $subcopy ?? __('Leave your name and phone — we will reach you on Telegram, WhatsApp or Viber.');
    $nameId = 'cb-name-'.$instance;
    $phoneId = 'cb-phone-'.$instance;
    $messengerId = 'cb-messenger-'.$instance;
@endphp
<section class="callback-banner" aria-labelledby="cb-title-{{ $instance }}">
    <div class="callback-banner-inner">
        <div class="callback-banner-copy">
            <h2 id="cb-title-{{ $instance }}" class="callback-banner-title">{{ $headline }}</h2>
            <p class="callback-banner-sub">{{ $subcopy }}</p>
        </div>

        <form
            action="{{ route('callback.store') }}"
            method="post"
            class="callback-banner-form"
            data-ajax-form
            data-callback-banner="{{ $instance }}"
        >
            @csrf
            <input type="hidden" name="page_url" value="{{ url()->current() }}">
            <input type="hidden" name="consent_privacy" value="1">
            <div class="hidden" aria-hidden="true">
                <label>Website URL<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label>
                <label>Fax<input type="text" name="fax_number" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="callback-banner-fields">
                <div class="callback-field">
                    <label class="callback-label" for="{{ $nameId }}">{{ __('Name') }}</label>
                    <input
                        id="{{ $nameId }}"
                        name="name"
                        type="text"
                        required
                        maxlength="120"
                        autocomplete="name"
                        class="callback-input"
                        placeholder="{{ __('Your name') }}"
                    >
                    <p class="callback-error" data-error-for="name" hidden></p>
                </div>

                <div class="callback-field callback-field--phone">
                    <label class="callback-label" for="{{ $phoneId }}">{{ __('Phone') }}</label>
                    <div class="callback-phone-row">
                        <input
                            id="{{ $phoneId }}"
                            name="phone"
                            type="tel"
                            required
                            maxlength="60"
                            autocomplete="tel"
                            inputmode="tel"
                            class="callback-input"
                            placeholder="+49 …"
                        >
                        <label class="sr-only" for="{{ $messengerId }}">{{ __('Preferred messenger') }}</label>
                        <select
                            id="{{ $messengerId }}"
                            name="messenger"
                            required
                            class="callback-select"
                            aria-label="{{ __('How should we contact you') }}"
                        >
                            <option value="telegram">{{ __('Telegram') }}</option>
                            <option value="whatsapp">{{ __('WhatsApp') }}</option>
                            <option value="viber">{{ __('Viber') }}</option>
                        </select>
                    </div>
                    <p class="callback-error" data-error-for="phone" hidden></p>
                    <p class="callback-error" data-error-for="messenger" hidden></p>
                </div>

                <div class="callback-field callback-field--submit">
                    <button type="submit" class="callback-submit">{{ __('Send') }}</button>
                </div>
            </div>

            <p class="callback-legal">
                {{ __('By sending, you agree to our') }}
                <a href="{{ locale_route('privacy') }}">{{ __('privacy policy') }}</a>.
                {{ __('We contact you only via the phone and messenger you choose.') }}
            </p>
            <p class="callback-status" data-form-status role="status"></p>
        </form>
    </div>
</section>