<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = config('meowmatrix.site_name', 'MEOWMATRIX');
        $market = \App\Support\Market::current();
        $title = $seo['title'] ?? 'MEOWMATRIX — European web & product studio';
        $description = $seo['description'] ?? 'Strategy, design and development for European product teams.';
        $canonicalPath = $seo['canonical'] ?? request()->getPathInfo();
        $canonical = site_url($canonicalPath === '/' ? '/' : $canonicalPath);
        $ogType = $seo['og_type'] ?? 'website';
        $ogImage = $seo['og_image'] ?? site_url('/images/og-default.png');
        if ($ogImage && ! str_starts_with($ogImage, 'http')) {
            $ogImage = site_url($ogImage);
        }
        $robots = $seo['robots'] ?? 'index,follow';
        $gsc = config('meowmatrix.google_site_verification');
        $pathForAlts = $canonicalPath === '/' ? '/' : $canonicalPath;
        $hreflangCurrent = $market['hreflang'] ?? 'en';
        $ogLocale = $market['og_locale'] ?? 'en_GB';
    @endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if(!empty($seo['rel_prev']))
        <link rel="prev" href="{{ $seo['rel_prev'] }}">
    @endif
    @if(!empty($seo['rel_next']))
        <link rel="next" href="{{ $seo['rel_next'] }}">
    @endif
    {{-- Self-referencing regional hreflang + alternates across EU + country hosts --}}
    @foreach(config('meowmatrix.markets', []) as $code => $m)
        <link rel="alternate" hreflang="{{ $m['hreflang'] ?? 'en' }}" href="{{ market_url($code, $pathForAlts) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ market_url('eu', $pathForAlts === '/' ? '/' : $pathForAlts) }}">
    @if(!empty(config('meowmatrix.hreflang.uk')))
        <link rel="alternate" hreflang="uk" href="{{ rtrim(config('meowmatrix.hreflang.uk'), '/') }}/">
    @endif
    @if($gsc)
        <meta name="google-site-verification" content="{{ $gsc }}">
    @endif

    {{-- Open Graph — business-card preview --}}
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $seo['og_title'] ?? $title }}">
    <meta property="og:description" content="{{ $seo['og_description'] ?? $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $seo['og_image_alt'] ?? $siteName }}">

    {{-- Twitter card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['og_title'] ?? $title }}">
    <meta name="twitter:description" content="{{ $seo['og_description'] ?? $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" href="/images/badger-logo.png" type="image/png">
    @php($gaId = trim((string) config('meowmatrix.analytics.ga_id', '')))
    @if($gaId !== '')
        <meta name="mm-ga-id" content="{{ $gaId }}">
        {{-- Consent Mode v2 defaults before any tag load; gtag.js loads only after cookie Accept --}}
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('consent', 'default', {
                ad_storage: 'denied',
                ad_user_data: 'denied',
                ad_personalization: 'denied',
                analytics_storage: 'denied',
                wait_for_update: 500
            });
        </script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@'.'type' => 'Organization',
            'name' => $siteName,
            'legalName' => $siteName,
            'url' => site_url('/'),
            'email' => contact_email(),
            'logo' => site_url('/images/badger-logo.png'),
            'image' => site_url('/images/og-default.png'),
            'description' => 'Ukrainian product studio helping European teams ship websites, platforms and growth-ready applications.',
            'areaServed' => ['EU', 'EEA', 'United Kingdom'],
            'sameAs' => array_values(array_filter([
                config('meowmatrix.instagram_url'),
                config('meowmatrix.digital_url'),
            ])),
            'contactPoint' => [[
                '@'.'type' => 'ContactPoint',
                'contactType' => 'sales',
                'email' => contact_email(),
                'availableLanguage' => ['English', 'Ukrainian'],
            ]],
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
    </script>
    @isset($breadcrumbs)
        <script type="application/ld+json">
            {!! json_encode([
                '@'.'context' => 'https://schema.org',
                '@'.'type' => 'BreadcrumbList',
                'itemListElement' => collect($breadcrumbs)->values()->map(fn ($crumb, $i) => [
                    '@'.'type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['label'],
                    'item' => $crumb['url'] ?? null,
                ])->all(),
            ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
        </script>
    @endisset
</head>
<body
    class="flex min-h-screen flex-col"
    @if(request()->cookie(config('meowmatrix.cookie.name', 'mm_cookie_consent')) === 'accepted')
        data-mm-cookies="accepted"
    @elseif(request()->cookie(config('meowmatrix.cookie.name', 'mm_cookie_consent')) === 'rejected')
        data-mm-cookies="rejected"
    @endif
>
    @include('partials.site-header')
    <main class="flex-1">
        @yield('content')
    </main>
    @include('partials.site-footer')
    @include('partials.consultation-modal')
    @include('partials.cookie-banner')
    @stack('scripts')
</body>
</html>
