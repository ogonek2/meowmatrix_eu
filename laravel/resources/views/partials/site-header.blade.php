@php
    $navItems = [
        ['route' => 'services.*', 'url' => locale_route('services.index'), 'label' => __('Services')],
        ['route' => 'cases.*', 'url' => locale_route('cases.index'), 'label' => __('Cases')],
        ['route' => 'blog.*', 'url' => locale_route('blog.index'), 'label' => __('Blog')],
        ['route' => 'team.*', 'url' => locale_route('team.index'), 'label' => __('Team')],
        ['route' => 'how-we-work', 'url' => locale_route('how-we-work'), 'label' => __('How we work')],
        ['route' => 'faq', 'url' => locale_route('faq'), 'label' => __('FAQ')],
        ['route' => 'brief', 'url' => locale_route('brief'), 'label' => __('Brief')],
    ];
@endphp
<header class="site-header" data-site-header>
    <div class="header-bar">
        <a href="{{ locale_route('home') }}" class="brand" aria-label="MEOWMATRIX home">
            @include('partials.brand-logo', ['compact' => true])
        </a>

        <nav class="header-nav" aria-label="{{ __('Primary') }}">
            @foreach($navItems as $item)
                <a
                    class="header-nav-link {{ request()->routeIs($item['route']) || request()->routeIs('*.'.$item['route']) ? 'is-active' : '' }}"
                    href="{{ $item['url'] }}"
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="header-actions">
            @include('partials.language-switcher', ['switcherId' => 'language-switcher-select'])
            @include('partials.country-switcher')
            <button type="button" class="btn-primary header-cta-contact" data-consult-open>{{ __('Contact us') }}</button>
            <button
                type="button"
                class="burger-btn"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="site-nav"
                aria-label="{{ __('Open menu') }}"
            >
                <span class="burger-box" aria-hidden="true">
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                    <span class="burger-line"></span>
                </span>
            </button>
        </div>
    </div>

    <div
        id="site-nav"
        class="nav-drawer"
        data-nav-panel
        hidden
    >
        <div class="nav-drawer-inner">
            <nav class="nav-drawer-links" aria-label="{{ __('Primary') }}">
                @foreach($navItems as $item)
                    <a
                        class="nav-drawer-link {{ request()->routeIs($item['route']) || request()->routeIs('*.'.$item['route']) ? 'is-active' : '' }}"
                        href="{{ $item['url'] }}"
                    >{{ $item['label'] }}</a>
                @endforeach
            </nav>
            <div class="nav-drawer-switcher space-y-3">
                @include('partials.language-switcher', ['switcherId' => 'language-switcher-select-drawer'])
                @include('partials.country-switcher')
            </div>
            <a href="mailto:{{ contact_email() }}" class="nav-drawer-email">
                {{ contact_email() }}
            </a>
        </div>
    </div>
</header>
<div class="nav-backdrop" data-nav-backdrop hidden></div>
