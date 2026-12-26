<footer class="mt-24 border-t border-white/10 bg-ink-900/50">
    <div class="container-page grid gap-10 py-14 md:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <div class="flex items-center gap-3">
                <img src="/images/logo-white-nobg.svg" alt="" class="h-9 w-9">
                <span class="font-mono text-sm tracking-[0.18em]">MEOWMATRIX</span>
            </div>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-mist-300">
                Ukrainian product studio working with clients across Europe. Strategy, design and engineering in one orbit.
            </p>
            <p class="mt-4 font-mono text-xs text-mist-300">
                <a class="hover:text-sky-400" href="mailto:{{ config('meowmatrix.contact_email') }}">{{ config('meowmatrix.contact_email') }}</a>
            </p>
        </div>
        <div>
            <p class="eyebrow mb-4">Explore</p>
            <ul class="space-y-2 text-sm text-mist-300">
                <li><a class="hover:text-white" href="{{ route('services.index') }}">Services</a></li>
                <li><a class="hover:text-white" href="{{ route('cases.index') }}">Cases</a></li>
                <li><a class="hover:text-white" href="{{ route('team.index') }}">Team</a></li>
                <li><a class="hover:text-white" href="{{ route('how-we-work') }}">How we work</a></li>
                <li><a class="hover:text-white" href="{{ route('brief') }}">Project brief</a></li>
            </ul>
        </div>
        <div>
            <p class="eyebrow mb-4">Legal & network</p>
            <ul class="space-y-2 text-sm text-mist-300">
                <li><a class="hover:text-white" href="{{ route('privacy') }}">Privacy policy</a></li>
                <li><a class="hover:text-white" href="{{ route('terms') }}">Terms of service</a></li>
                <li><a class="hover:text-white" href="{{ route('cookies') }}">Cookie policy</a></li>
                <li><a class="hover:text-white" href="{{ config('meowmatrix.digital_url') }}" hreflang="uk">meowmatrix.digital</a></li>
                <li><a class="hover:text-white" href="{{ config('meowmatrix.telegram_manager') }}" rel="noopener">Telegram</a></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-2 py-5 text-xs text-mist-300 sm:flex-row sm:justify-between">
            <p>© {{ date('Y') }} MEOWMATRIX. Crafted in Ukraine for Europe.</p>
            <p class="font-mono">Laravel · Vue · React · Next · Nuxt</p>
        </div>
    </div>
</footer>
