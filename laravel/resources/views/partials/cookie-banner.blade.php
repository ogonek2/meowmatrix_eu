@php
    $cookieName = config('meowmatrix.cookie.name', 'mm_cookie_consent');
    $hasChoice = request()->cookie($cookieName);
@endphp
@unless($hasChoice)
<div class="fixed inset-x-0 bottom-0 z-50 p-4" data-cookie-banner role="dialog" aria-label="Cookie consent">
    <div class="container-page">
        <div class="panel flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="max-w-2xl">
                <p class="font-semibold text-white">Cookies</p>
                <p class="mt-1 text-sm text-mist-300">
                    We use necessary cookies to run the site. Optional analytics cookies load only if you accept.
                    Read our <a class="text-sky-400 underline" href="{{ route('cookies') }}">cookie policy</a>.
                </p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row">
                <button type="button" class="btn-ghost" data-cookie-choice="rejected">Reject</button>
                <button type="button" class="btn-primary" data-cookie-choice="accepted">Accept</button>
            </div>
        </div>
    </div>
</div>
@endunless
