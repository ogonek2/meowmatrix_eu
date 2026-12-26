<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $title = $seo['title'] ?? 'MEOWMATRIX — European web & product studio';
        $description = $seo['description'] ?? 'Strategy, design and development for European product teams.';
        $canonicalPath = $seo['canonical'] ?? request()->getPathInfo();
        $canonical = site_url($canonicalPath === '/' ? '/' : $canonicalPath);
        $ogImage = site_url('/images/og-default.png');
    @endphp
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="alternate" hreflang="en" href="{{ $canonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
    @if(!empty(config('meowmatrix.hreflang.uk')))
        <link rel="alternate" hreflang="uk" href="{{ rtrim(config('meowmatrix.hreflang.uk'), '/') }}/">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_GB">
    <meta property="og:site_name" content="MEOWMATRIX">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" href="/images/badger-logo.png" type="image/png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <script type="application/ld+json">
        {!! json_encode([
            '@'.'context' => 'https://schema.org',
            '@'.'type' => 'Organization',
            'name' => 'MEOWMATRIX',
            'url' => site_url('/'),
            'email' => config('meowmatrix.contact_email'),
            'logo' => site_url('/images/badger-logo.png'),
            'sameAs' => array_values(array_filter([
                config('meowmatrix.instagram_url'),
                config('meowmatrix.telegram_manager'),
                config('meowmatrix.digital_url'),
            ])),
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
    </script>
</head>
<body class="min-h-screen flex flex-col">
    {{-- flex + main grow keeps footer/cookie from colliding with short pages --}}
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
