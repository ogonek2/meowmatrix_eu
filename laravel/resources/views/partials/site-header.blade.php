<header class="sticky top-0 z-40 border-b border-white/10 bg-ink-950/90 backdrop-blur-xl">
    <div class="container-page flex items-center justify-between gap-4 py-3.5">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="MEOWMATRIX home">
            <img src="/images/badger-logo.png" alt="MEOWMATRIX" class="h-10 w-auto max-w-[140px] object-contain object-left md:h-11">
        </a>

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary">
            <a class="nav-link {{ request()->routeIs('services.*') ? 'nav-link-active' : '' }}" href="{{ route('services.index') }}">Services</a>
            <a class="nav-link {{ request()->routeIs('cases.*') ? 'nav-link-active' : '' }}" href="{{ route('cases.index') }}">Cases</a>
            <a class="nav-link {{ request()->routeIs('team.*') ? 'nav-link-active' : '' }}" href="{{ route('team.index') }}">Team</a>
            <a class="nav-link {{ request()->routeIs('how-we-work') ? 'nav-link-active' : '' }}" href="{{ route('how-we-work') }}">How we work</a>
            <a class="nav-link {{ request()->routeIs('faq') ? 'nav-link-active' : '' }}" href="{{ route('faq') }}">FAQ</a>
            <a class="nav-link {{ request()->routeIs('brief') ? 'nav-link-active' : '' }}" href="{{ route('brief') }}">Brief</a>
        </nav>

        <div class="flex items-center gap-3">
            <button type="button" class="btn-primary hidden sm:inline-flex" data-consult-open>Book a call</button>
            <button type="button" class="btn-ghost lg:hidden px-3 py-2" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Open menu">Menu</button>
        </div>
    </div>
    <div id="mobile-nav" class="container-page hidden pb-4 lg:hidden" data-nav-panel>
        <div class="panel flex flex-col gap-3">
            <a class="nav-link" href="{{ route('services.index') }}">Services</a>
            <a class="nav-link" href="{{ route('cases.index') }}">Cases</a>
            <a class="nav-link" href="{{ route('team.index') }}">Team</a>
            <a class="nav-link" href="{{ route('how-we-work') }}">How we work</a>
            <a class="nav-link" href="{{ route('faq') }}">FAQ</a>
            <a class="nav-link" href="{{ route('brief') }}">Brief</a>
            <button type="button" class="btn-primary" data-consult-open>Book a call</button>
        </div>
    </div>
</header>
