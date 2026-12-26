<footer class="section-glass mt-24">
    <div class="container-page grid gap-10 py-14 md:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <a href="{{ route('home') }}" class="brand" aria-label="MEOWMATRIX home">
                @include('partials.brand-logo', ['compact' => true])
            </a>
            <p class="mt-5 max-w-md text-sm leading-relaxed text-mist-300">
                Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.
                @php($m = \App\Support\Market::current())
                @if(($m['code'] ?? 'eu') !== 'eu')
                    Currently viewing the {{ $m['label'] ?? '' }} site ({{ $m['currency'] ?? '' }} context).
                @endif
            </p>
            <p class="mt-4 text-sm text-mist-100">
                <a class="font-medium hover:text-accent" href="mailto:{{ contact_email() }}">{{ contact_email() }}</a>
            </p>
            <div class="mt-5">
                @include('partials.country-switcher')
            </div>
        </div>
        <div>
            <p class="eyebrow mb-4">Explore</p>
            <ul class="space-y-2 text-sm text-mist-300">
                <li><a class="hover:text-accent" href="{{ route('services.index') }}">Services</a></li>
                <li><a class="hover:text-accent" href="{{ route('cases.index') }}">Cases</a></li>
                <li><a class="hover:text-accent" href="{{ route('blog.index') }}">Blog</a></li>
                <li><a class="hover:text-accent" href="{{ route('team.index') }}">Team</a></li>
                <li><a class="hover:text-accent" href="{{ route('how-we-work') }}">How we work</a></li>
                <li><a class="hover:text-accent" href="{{ route('brief') }}">Project brief</a></li>
            </ul>
        </div>
        <div>
            <p class="eyebrow mb-4">Legal & network</p>
            <ul class="space-y-2 text-sm text-mist-300">
                <li><a class="hover:text-accent" href="{{ route('privacy') }}">Privacy policy</a></li>
                <li><a class="hover:text-accent" href="{{ route('terms') }}">Terms of service</a></li>
                <li><a class="hover:text-accent" href="{{ route('cookies') }}">Cookie policy</a></li>
                <li><a class="hover:text-accent" href="{{ config('meowmatrix.digital_url') }}" hreflang="uk">meowmatrix.digital</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/50">
        <div class="container-page flex flex-col gap-2 py-5 text-xs text-mist-300 sm:flex-row sm:justify-between">
            <p>© {{ date('Y') }} MEOWMATRIX. Crafted in Ukraine for Europe.</p>
            <p>Laravel · Vue · React · Next · Nuxt</p>
        </div>
    </div>
</footer>
