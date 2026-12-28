@extends('layouts.site')

@section('content')
@php
    $inPlaceKey = match ($market['code'] ?? 'eu') {
        'pl' => 'in Poland',
        'nl' => 'in the Netherlands',
        'ie' => 'in Ireland',
        'se' => 'in Sweden',
        default => 'in Europe',
    };
    $builtWithKey = match ($market['code'] ?? 'eu') {
        'pl' => 'Built with Poland in mind',
        'nl' => 'Built with the Netherlands in mind',
        'ie' => 'Built with Ireland in mind',
        'se' => 'Built with Sweden in mind',
        default => 'Built with Europe in mind',
    };
@endphp
<section class="hero-shell">
    <div class="container-page flex flex-col items-center py-16 text-center md:py-24 lg:py-28">
        <div class="fade-up mx-auto max-w-3xl">
            <p class="eyebrow justify-center">{{ \App\Support\Market::copy('home_eyebrow', $market['copy']['home_eyebrow'] ?? 'European web & product studio') }}</p>
            <h1 class="display mt-5">
                {{ __('We bring digital ideas to life') }}
                <span class="display-accent whitespace-nowrap">{{ __($inPlaceKey) }}</span>
            </h1>
            <p class="lede lede-center mt-6">
                {{ \App\Support\Market::copy('home_lede', $market['copy']['home_lede'] ?? '') }}
            </p>
            <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <button type="button" class="btn-primary" data-consult-open>
                    {{ __('Book a 20-minute intro call') }}
                    <span aria-hidden="true">→</span>
                </button>
                <a href="{{ locale_route('how-we-work') }}" class="btn-ghost">{{ __('See our process') }}</a>
            </div>
        </div>
    </div>
</section>

<section class="stat-bar">
    <div class="container-page grid grid-cols-2 divide-x divide-ink-950/8 md:grid-cols-4">
        @foreach([
            ['20 min', __('intro call')],
            ['1', __('team · strategy → launch')],
            [($market['currency'] ?? 'EUR'), __('currency context')],
            ['CMS', __('independent EU admin')],
        ] as [$value, $label])
            <div class="stat-item px-3">
                <p class="stat-value">{{ $value }}</p>
                <p class="stat-label">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

@if(($market['code'] ?? 'eu') !== 'eu')
<section class="container-page py-10 md:py-12">
    <p class="eyebrow">{{ __('Local market context') }}</p>
    <h2 class="section-title mt-3 max-w-2xl">{{ __($builtWithKey) }}</h2>
    <div class="mt-6 grid gap-6 md:grid-cols-3">
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ __('Payments') }}</p>
            <p class="mt-2 text-mist-200">{{ implode(' · ', $market['payments'] ?? []) }}</p>
        </div>
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ __('Delivery') }}</p>
            <p class="mt-2 text-mist-200">{{ implode(' · ', $market['delivery'] ?? []) }}</p>
        </div>
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ __('Channels') }}</p>
            <p class="mt-2 text-mist-200">{{ implode(' · ', $market['marketplaces'] ?? []) }}</p>
        </div>
    </div>
</section>
@endif

<section class="container-page py-16 md:py-20">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">{{ __('Industries') }}</p>
            <h2 class="section-title mt-4 max-w-xl">{{ __('Trusted by teams building in Europe') }}</h2>
        </div>
        <p class="lede md:text-right">{{ __('SaaS, fintech, culture, health and commerce — clarity and speed over noise.') }}</p>
    </div>
    <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-sm font-semibold uppercase tracking-[0.12em] text-mist-300">
        @foreach(['SaaS','Fintech','Web3','Culture & Arts','E-commerce','Healthtech'] as $label)
            <span>{{ __($label) }}</span>
        @endforeach
    </div>
</section>

<section class="section-glass py-16 md:py-20">
    <div class="container-page">
        <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">{{ __('Services') }}</p>
                <h2 class="section-title mt-4">{{ __('What we build') }}</h2>
                <p class="lede mt-4">{{ __('Product-minded delivery for European teams.') }}</p>
            </div>
            <a href="{{ locale_route('services.index') }}" class="btn-ghost shrink-0">{{ __('All services') }}</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse($services as $service)
                <a href="{{ locale_route('services.show', $service->slug) }}" class="service-row group flex gap-5">
                    <span class="service-icon-badge" aria-hidden="true">
                        @include('partials.service-icon', ['name' => $service->icon, 'class' => 'h-6 w-6'])
                    </span>
                    <span>
                        <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-accent">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="mt-2 block text-xl font-extrabold tracking-tight text-white group-hover:text-accent">{{ $service->title }}</span>
                        <span class="mt-2 block text-sm leading-relaxed text-mist-300">
                            {{ \Illuminate\Support\Str::limit(strip_tags($service->lead ?: $service->description), 140) }}
                        </span>
                        @if($service->children->isNotEmpty())
                            <span class="mt-3 block text-xs font-medium text-mist-300">{{ trans_choice(':count related offer|:count related offers', $service->children->count(), ['count' => $service->children->count()]) }}</span>
                        @endif
                    </span>
                </a>
            @empty
                <p class="text-mist-300">{{ __('Services will appear here once the CMS is seeded.') }}</p>
            @endforelse
        </div>
    </div>
</section>

@include('partials.callback-banner', [
    'instance' => 'home-services',
    'headline' => __('Tell us what to build'),
    'subcopy' => __('Share your name and phone — pick Telegram, WhatsApp or Viber and we will follow up.'),
])

@if($cases->isNotEmpty())
<section class="container-page py-16 md:py-20">
    <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">{{ __('Cases') }}</p>
            <h2 class="section-title mt-4">{{ __('Selected work') }}</h2>
        </div>
        <a href="{{ locale_route('cases.index') }}" class="btn-ghost">{{ __('All cases') }}</a>
    </div>
    <div class="grid gap-5 md:grid-cols-3">
        @foreach($cases->take(3) as $case)
            <a href="{{ locale_route('cases.show', $case->slug) }}" class="image-tile group aspect-[4/5]">
                @if($case->imageUrl())
                    <img src="{{ $case->imageUrl() }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                @else
                    <div class="h-full w-full bg-mist-200"></div>
                @endif
                <span class="image-tile-arrow" aria-hidden="true">↗</span>
                <span class="image-tile-copy">
                    <span class="block text-lg font-extrabold text-white">{{ $case->title }}</span>
                    <span class="mt-1 block text-sm text-white/80">
                        @if($case->is_demo)
                            {{ $case->demoBadgeLabel() }} ·
                        @endif
                        {{ $case->category ?: __('Case study') }}
                    </span>
                </span>
            </a>
        @endforeach
    </div>
</section>
@endif

@if(($posts ?? collect())->isNotEmpty())
<section class="section-glass py-16 md:py-20">
    <div class="container-page">
        <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">{{ __('Blog') }}</p>
                <h2 class="section-title mt-4">{{ __('Latest insights') }}</h2>
                <p class="lede mt-4">{{ __('UX, SEO and architecture notes for European product teams.') }}</p>
            </div>
            <a href="{{ locale_route('blog.index') }}" class="btn-ghost shrink-0">{{ __('All articles') }}</a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($posts as $post)
                <a href="{{ locale_route('blog.show', $post->slug) }}" class="panel group block transition hover:shadow-[8px_8px_0_0_var(--color-accent)]">
                    @if($post->imageUrl())
                        <img src="{{ $post->imageUrl() }}" alt="" class="mb-4 aspect-[16/10] w-full object-cover" loading="lazy" style="border:2px solid #000">
                    @endif
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ $post->category?->name ?? __('Article') }}</p>
                    <h3 class="mt-2 text-lg font-bold text-white group-hover:text-accent">{{ $post->title }}</h3>
                    <p class="mt-2 text-sm text-mist-300">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 110) }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="container-page py-16 md:py-20">
    <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="eyebrow">{{ __('Stack') }}</p>
            <h2 class="section-title mt-4">{{ __('Why Laravel + Vue.js') }}</h2>
            <p class="lede mt-5">
                {{ __('Stable backends, clear admin panels, and maintainable front-ends — so your product runs without constant developer involvement.') }}
            </p>
            <a href="{{ locale_route('how-we-work') }}" class="btn-ghost mt-8">{{ __('How we work') }}</a>
        </div>
        <div class="flex flex-wrap gap-3">
            @foreach(['Laravel','Vue 3','React','Next.js','Nuxt','Automation','Admin / CMS'] as $tag)
                <span class="border-2 border-black bg-ink-900 px-4 py-2 text-sm font-medium text-mist-100 shadow-[3px_3px_0_0_#000]">{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

@if($testimonials->isNotEmpty())
<section class="container-page py-16 md:py-20">
    <p class="eyebrow">{{ __('Testimonials') }}</p>
    <h2 class="section-title mt-4">{{ __('Client feedback') }}</h2>
    <div class="mt-10 grid gap-5 md:grid-cols-2">
        @foreach($testimonials as $item)
            <blockquote class="panel">
                <p class="text-base leading-relaxed text-mist-100">“{{ $item->content }}”</p>
                <footer class="mt-5">
                    <p class="font-semibold text-white">{{ $item->client_name }}</p>
                    <p class="text-sm text-mist-300">
                        {{ collect([$item->client_position, $item->client_company])->filter()->implode(' · ') }}
                    </p>
                </footer>
            </blockquote>
        @endforeach
    </div>
</section>
@endif

@if($team->isNotEmpty())
<section class="team-roster py-16 md:py-20" aria-labelledby="home-team-title">
    <div class="team-roster-bg" aria-hidden="true"></div>
    <div class="container-page">
        <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">{{ __('Team') }}</p>
                <h2 id="home-team-title" class="section-title mt-4">{{ __('A senior, product-minded crew') }}</h2>
            </div>
            <a href="{{ locale_route('team.index') }}" class="btn-ghost">{{ __('Meet the team') }}</a>
        </div>
        <div class="team-rail">
            @foreach($team as $member)
                @include('partials.team-card', ['member' => $member, 'linkFallback' => locale_route('team.index')])
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.callback-banner', [
    'instance' => 'home-mid',
    'headline' => __('Prefer a messenger reply?'),
    'subcopy' => __('Leave a callback request — name, phone, and your preferred channel.'),
])

@if($faqs->isNotEmpty())
<section class="container-page py-16 md:py-20">
    <div class="mb-8 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">{{ __('FAQ') }}</p>
            <h2 class="section-title mt-4">{{ __('Common questions') }}</h2>
        </div>
        <a href="{{ locale_route('faq') }}" class="btn-ghost">{{ __('All FAQ') }}</a>
    </div>
    <div class="space-y-3">
        @foreach($faqs as $faq)
            <details class="panel group">
                <summary class="cursor-pointer list-none font-semibold text-white">{{ $faq->question }}</summary>
                <div class="prose-site mt-3 max-w-none text-sm">{!! $faq->answer !!}</div>
            </details>
        @endforeach
    </div>
</section>
@endif

@include('partials.callback-banner', [
    'instance' => 'home-bottom',
    'headline' => __('Ready to talk?'),
    'subcopy' => __('Send a callback request now, or use Contact us / the brief when you prefer email.'),
])

@push('head')
@if($faqs->isNotEmpty())
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@'.'type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($f) => [
        '@'.'type' => 'Question',
        'name' => $f->question,
        'acceptedAnswer' => [
            '@'.'type' => 'Answer',
            'text' => trim(strip_tags($f->answer)),
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endif
@endpush
@endsection
