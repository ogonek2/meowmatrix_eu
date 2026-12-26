<header class="site-header">
    <div class="container-page flex items-center justify-between gap-4 py-3.5">
        <a href="{{ route('home') }}" aria-label="MEOWMATRIX home">
            @include('partials.brand-logo')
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
            <a href="mailto:{{ config('meowmatrix.contact_email') }}" class="hidden text-sm font-medium text-ink-950 xl:inline">{{ config('meowmatrix.contact_email') }}</a>
            <button type="button" class="btn-primary hidden sm:inline-flex" data-consult-open>Book a call</button>
            <button type="button" class="glass inline-flex h-11 w-11 items-center justify-center rounded-xl text-ink-950 lg:hidden" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Open menu">
                <span class="sr-only">Menu</span>
                <svg width="18" height="12" viewBox="0 0 18 12" fill="none" aria-hidden="true"><path d="M0 1h18M0 6h18M0 11h18" stroke="currentColor" stroke-width="1.8"/></svg>
            </button>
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
