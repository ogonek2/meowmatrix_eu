<header class="site-header" data-site-header>
    <div class="header-bar">
        <a href="{{ route('home') }}" class="brand" aria-label="MEOWMATRIX home">
            @include('partials.brand-logo', ['compact' => true])
        </a>

        <div class="header-actions">
            <a href="mailto:{{ config('meowmatrix.contact_email') }}" class="btn-ghost header-cta-mail">Write to us</a>
            <button type="button" class="btn-primary header-cta-contact" data-consult-open>Contact us</button>
            <button
                type="button"
                class="burger-btn"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="site-nav"
                aria-label="Open menu"
            >
                <span class="burger-box" aria-hidden="true">
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                </span>
            </button>
        </div>
    </div>

    {{-- Links stay in SSR HTML for SEO; visually revealed when open --}}
    <div
        id="site-nav"
        class="nav-drawer"
        data-nav-panel
        hidden
    >
        <div class="nav-drawer-inner">
            <nav class="nav-drawer-links" aria-label="Primary">
                <a class="nav-drawer-link {{ request()->routeIs('services.*') ? 'is-active' : '' }}" href="{{ route('services.index') }}">Services</a>
                <a class="nav-drawer-link {{ request()->routeIs('cases.*') ? 'is-active' : '' }}" href="{{ route('cases.index') }}">Cases</a>
                <a class="nav-drawer-link {{ request()->routeIs('blog.*') ? 'is-active' : '' }}" href="{{ route('blog.index') }}">Blog</a>
                <a class="nav-drawer-link {{ request()->routeIs('team.*') ? 'is-active' : '' }}" href="{{ route('team.index') }}">Team</a>
                <a class="nav-drawer-link {{ request()->routeIs('how-we-work') ? 'is-active' : '' }}" href="{{ route('how-we-work') }}">How we work</a>
                <a class="nav-drawer-link {{ request()->routeIs('faq') ? 'is-active' : '' }}" href="{{ route('faq') }}">FAQ</a>
                <a class="nav-drawer-link {{ request()->routeIs('brief') ? 'is-active' : '' }}" href="{{ route('brief') }}">Brief</a>
            </nav>
            <a href="mailto:{{ config('meowmatrix.contact_email') }}" class="nav-drawer-email">
                {{ config('meowmatrix.contact_email') }}
            </a>
        </div>
    </div>
</header>
<div class="nav-backdrop" data-nav-backdrop hidden></div>
