@php
    $navItems = [
        ['route' => 'services.*', 'url' => route('services.index'), 'label' => 'Services'],
        ['route' => 'cases.*', 'url' => route('cases.index'), 'label' => 'Cases'],
        ['route' => 'blog.*', 'url' => route('blog.index'), 'label' => 'Blog'],
        ['route' => 'team.*', 'url' => route('team.index'), 'label' => 'Team'],
        ['route' => 'how-we-work', 'url' => route('how-we-work'), 'label' => 'How we work'],
        ['route' => 'faq', 'url' => route('faq'), 'label' => 'FAQ'],
        ['route' => 'brief', 'url' => route('brief'), 'label' => 'Brief'],
    ];
@endphp
<header class="site-header" data-site-header>
    <div class="header-bar">
        <a href="{{ route('home') }}" class="brand" aria-label="MEOWMATRIX home">
            @include('partials.brand-logo', ['compact' => true])
        </a>

        <nav class="header-nav" aria-label="Primary">
            @foreach($navItems as $item)
                <a
                    class="header-nav-link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
                    href="{{ $item['url'] }}"
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="header-actions">
            @include('partials.country-switcher')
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

    {{-- Mobile drawer: same destinations; revealed only below the desktop nav breakpoint --}}
    <div
        id="site-nav"
        class="nav-drawer"
        data-nav-panel
        hidden
    >
        <div class="nav-drawer-inner">
            <nav class="nav-drawer-links" aria-label="Primary">
                @foreach($navItems as $item)
                    <a
                        class="nav-drawer-link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}"
                        href="{{ $item['url'] }}"
                    >{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <div class="nav-drawer-switcher">
                @include('partials.country-switcher')
            </div>
            <a href="mailto:{{ contact_email() }}" class="nav-drawer-email">
                {{ contact_email() }}
            </a>
        </div>
    </div>
</header>
<div class="nav-backdrop" data-nav-backdrop hidden></div>
