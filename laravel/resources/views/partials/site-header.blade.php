<header class="site-header">
    <div class="header-row header-row-nav">
        <a href="{{ route('home') }}" class="brand" aria-label="MEOWMATRIX home">
            @include('partials.brand-logo', ['compact' => true])
        </a>
        <nav class="nav-scroll" aria-label="Primary">
            <a class="nav-link {{ request()->routeIs('services.*') ? 'nav-link-active' : '' }}" href="{{ route('services.index') }}">Services</a>
            <a class="nav-link {{ request()->routeIs('cases.*') ? 'nav-link-active' : '' }}" href="{{ route('cases.index') }}">Cases</a>
            <a class="nav-link {{ request()->routeIs('blog.*') ? 'nav-link-active' : '' }}" href="{{ route('blog.index') }}">Blog</a>
            <a class="nav-link {{ request()->routeIs('team.*') ? 'nav-link-active' : '' }}" href="{{ route('team.index') }}">Team</a>
            <a class="nav-link {{ request()->routeIs('how-we-work') ? 'nav-link-active' : '' }}" href="{{ route('how-we-work') }}">How we work</a>
            <a class="nav-link {{ request()->routeIs('faq') ? 'nav-link-active' : '' }}" href="{{ route('faq') }}">FAQ</a>
            <a class="nav-link {{ request()->routeIs('brief') ? 'nav-link-active' : '' }}" href="{{ route('brief') }}">Brief</a>
        </nav>
    </div>
    <div class="header-row header-row-cta">
        <a href="mailto:{{ config('meowmatrix.contact_email') }}" class="hidden text-sm font-medium text-mist-200 sm:inline hover:text-accent">
            {{ config('meowmatrix.contact_email') }}
        </a>
        <div class="ml-auto flex flex-wrap items-center gap-2 sm:gap-3">
            <a href="mailto:{{ config('meowmatrix.contact_email') }}" class="btn-ghost">Write to us</a>
            <button type="button" class="btn-primary" data-consult-open>Contact us</button>
        </div>
    </div>
</header>
