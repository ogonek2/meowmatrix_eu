<header class="sticky top-0 z-40 border-b border-white/10 bg-ink-950/80 backdrop-blur-xl">
    <div class="container-page flex items-center justify-between gap-4 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="MEOWMATRIX home">
            <img src="/images/logo-white-nobg.svg" alt="" class="h-10 w-10" width="40" height="40">
            <span class="font-mono text-sm tracking-[0.18em] text-white">MEOWMATRIX</span>
        </a>

        <nav class="hidden items-center gap-7 md:flex" aria-label="Primary">
            <a class="nav-link {{ request()->routeIs('services.*') ? 'nav-link-active' : '' }}" href="{{ route('services.index') }}">Services</a>
            <a class="nav-link {{ request()->routeIs('cases.*') ? 'nav-link-active' : '' }}" href="{{ route('cases.index') }}">Cases</a>
            <a class="nav-link {{ request()->routeIs('team.*') ? 'nav-link-active' : '' }}" href="{{ route('team.index') }}">Team</a>
            <a class="nav-link {{ request()->routeIs('how-we-work') ? 'nav-link-active' : '' }}" href="{{ route('how-we-work') }}">How we work</a>
            <a class="nav-link {{ request()->routeIs('faq') ? 'nav-link-active' : '' }}" href="{{ route('faq') }}">FAQ</a>
            <a class="nav-link {{ request()->routeIs('brief') ? 'nav-link-active' : '' }}" href="{{ route('brief') }}">Brief</a>
        </nav>

        <div class="flex items-center gap-3">
            <button type="button" class="btn-primary hidden sm:inline-flex" data-consult-open>Book a call</button>
            <button type="button" class="btn-ghost md:hidden" data-nav-toggle aria-label="Open menu">Menu</button>
        </div>
    </div>
    <div class="container-page hidden pb-4 md:hidden" data-nav-panel>
        <div class="panel flex flex-col gap-3">
            <a href="{{ route('services.index') }}">Services</a>
            <a href="{{ route('cases.index') }}">Cases</a>
            <a href="{{ route('team.index') }}">Team</a>
            <a href="{{ route('how-we-work') }}">How we work</a>
            <a href="{{ route('faq') }}">FAQ</a>
            <a href="{{ route('brief') }}">Brief</a>
            <button type="button" class="btn-primary" data-consult-open>Book a call</button>
        </div>
    </div>
</header>
