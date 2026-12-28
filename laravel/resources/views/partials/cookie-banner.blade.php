@php
    $cookieName = config('meowmatrix.cookie.name', 'mm_cookie_consent');
    $hasChoice = request()->cookie($cookieName);
@endphp
@unless($hasChoice)
<div class="fixed inset-x-0 bottom-0 z-50 px-4 pb-4 pt-2 pointer-events-none" data-cookie-banner role="dialog" aria-label="{{ __('Cookie consent') }}">
    <div class="container-page pointer-events-auto">
        <div class="cookie-bar flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold text-white">{{ __('Cookies') }}</p>
                <p class="mt-1 text-xs leading-relaxed text-mist-300 sm:text-sm">
                    {{ __('Necessary cookies keep the site running. Analytics load only if you accept.') }}
                    <a class="text-accent underline" href="{{ locale_route('cookies') }}">{{ __('Cookie policy') }}</a>.
                </p>
            </div>
            <div class="flex shrink-0 gap-2">
                <button type="button" class="btn-ghost px-4 py-2 text-xs" data-cookie-choice="rejected">{{ __('Reject') }}</button>
                <button type="button" class="btn-primary px-4 py-2 text-xs" data-cookie-choice="accepted">{{ __('Accept') }}</button>
            </div>
        </div>
    </div>
</div>
@endunless