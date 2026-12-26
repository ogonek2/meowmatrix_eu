@extends('layouts.site')

@section('content')
<section class="hero-shell">
    <div class="container-page flex flex-col items-center py-16 text-center md:py-24 lg:py-28">
        <div class="fade-up mx-auto max-w-3xl">
            <p class="eyebrow justify-center">European web & product studio</p>
            <h1 class="display mt-5">
                We bring digital ideas
                <span class="display-accent"> to life in Europe</span>
            </h1>
            <p class="lede lede-center mt-6">
                Strategy, design and development in one orbit. A Ukrainian team working with European product teams
                to ship websites, platforms and launch materials that convert and age well.
            </p>
            <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <button type="button" class="btn-primary" data-consult-open>
                    Book a 20-minute intro call
                    <span aria-hidden="true">→</span>
                </button>
                <a href="{{ route('how-we-work') }}" class="btn-ghost">See our process</a>
            </div>
        </div>
    </div>
</section>

<section class="stat-bar">
    <div class="container-page grid grid-cols-2 divide-x divide-ink-950/8 md:grid-cols-4">
        @foreach([
            ['20 min', 'intro call'],
            ['1 team', 'strategy → launch'],
            ['EU + UA', 'delivery model'],
            ['CMS', 'independent EU admin'],
        ] as [$value, $label])
            <div class="stat-item px-3">
                <p class="stat-value">{{ $value }}</p>
                <p class="stat-label">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="container-page py-16 md:py-20">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">Industries</p>
            <h2 class="section-title mt-4 max-w-xl">Trusted by teams building in Europe</h2>
        </div>
        <p class="lede md:text-right">SaaS, fintech, culture, health and commerce — clarity and speed over noise.</p>
    </div>
    <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-sm font-semibold uppercase tracking-[0.12em] text-mist-300">
        @foreach(['SaaS','Fintech','Web3','Culture & Arts','E-commerce','Healthtech'] as $label)
            <span>{{ $label }}</span>
        @endforeach
    </div>
</section>

<section class="section-glass py-16 md:py-20">
    <div class="container-page">
        <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">Services</p>
                <h2 class="section-title mt-4">What we build</h2>
                <p class="lede mt-4">Product-minded delivery for European teams.</p>
            </div>
            <a href="{{ route('services.index') }}" class="btn-ghost shrink-0">All services</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2">
            @forelse($services as $service)
                <a href="{{ route('services.show', $service->slug) }}" class="service-row group flex gap-5">
                    <span class="mt-1 grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-white/70 text-accent shadow-sm backdrop-blur-sm">
                        @include('partials.service-icon', ['name' => $service->icon, 'class' => 'h-6 w-6'])
                    </span>
                    <span>
                        <span class="block text-xs font-semibold uppercase tracking-[0.14em] text-accent">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="mt-2 block text-xl font-extrabold tracking-tight text-ink-950 group-hover:text-accent">{{ $service->title }}</span>
                        <span class="mt-2 block text-sm leading-relaxed text-mist-300">
                            {{ \Illuminate\Support\Str::limit(strip_tags($service->lead ?: $service->description), 140) }}
                        </span>
                        @if($service->children->isNotEmpty())
                            <span class="mt-3 block text-xs font-medium text-ink-950/55">{{ $service->children->count() }} related offers</span>
                        @endif
                    </span>
                </a>
            @empty
                <p class="text-mist-300">Services will appear here once the CMS is seeded.</p>
            @endforelse
        </div>
    </div>
</section>

@if($cases->isNotEmpty())
<section class="container-page py-16 md:py-20">
    <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">Cases</p>
            <h2 class="section-title mt-4">Selected work</h2>
        </div>
        <a href="{{ route('cases.index') }}" class="btn-ghost">All cases</a>
    </div>
    <div class="grid gap-5 md:grid-cols-3">
        @foreach($cases->take(3) as $case)
            <a href="{{ route('cases.show', $case->slug) }}" class="image-tile group aspect-[4/5]">
                @if($case->imageUrl())
                    <img src="{{ $case->imageUrl() }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                @else
                    <div class="h-full w-full bg-mist-200"></div>
                @endif
                <span class="image-tile-arrow" aria-hidden="true">↗</span>
                <span class="image-tile-copy">
                    <span class="block text-lg font-extrabold text-white">{{ $case->title }}</span>
                    <span class="mt-1 block text-sm text-white/80">{{ $case->category ?: 'Case study' }}</span>
                </span>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="section-glass py-16 md:py-20">
    <div class="container-page grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="eyebrow">Stack</p>
            <h2 class="section-title mt-4">Why Laravel + Vue.js</h2>
            <p class="lede mt-5">
                Stable backends, clear admin panels, and maintainable front-ends — so your product runs without constant developer involvement.
            </p>
            <a href="{{ route('how-we-work') }}" class="btn-ghost mt-8">How we work</a>
        </div>
        <div class="flex flex-wrap gap-3">
            @foreach(['Laravel','Vue 3','React','Next.js','Nuxt','Automation','Admin / CMS'] as $tag)
                <span class="glass rounded-full px-4 py-2 text-sm font-medium text-ink-950">{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

@if($testimonials->isNotEmpty())
<section class="container-page py-16 md:py-20">
    <p class="eyebrow">Testimonials</p>
    <h2 class="section-title mt-4">Client feedback</h2>
    <div class="mt-10 grid gap-5 md:grid-cols-2">
        @foreach($testimonials as $item)
            <blockquote class="panel">
                <p class="text-base leading-relaxed text-ink-950">“{{ $item->content }}”</p>
                <footer class="mt-5">
                    <p class="font-semibold text-ink-950">{{ $item->client_name }}</p>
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
<section class="section-glass py-16 md:py-20">
    <div class="container-page">
        <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">Team</p>
                <h2 class="section-title mt-4">A senior, product-minded crew</h2>
            </div>
            <a href="{{ route('team.index') }}" class="btn-ghost">Meet the team</a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($team as $member)
                <a href="{{ $member->show_on_detail_page ? route('team.show', $member->slug) : route('team.index') }}" class="panel text-center transition hover:-translate-y-0.5">
                    @if($member->photoUrl())
                        <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-24 w-24 rounded-full object-cover" loading="lazy">
                    @else
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-mist-200 text-xl font-extrabold text-accent">{{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}</div>
                    @endif
                    <h3 class="mt-4 font-extrabold text-ink-950">{{ $member->name }}</h3>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $member->role }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($faqs->isNotEmpty())
<section class="container-page py-16 md:py-20">
    <div class="mb-8 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">FAQ</p>
            <h2 class="section-title mt-4">Common questions</h2>
        </div>
        <a href="{{ route('faq') }}" class="btn-ghost">All FAQ</a>
    </div>
    <div class="space-y-3">
        @foreach($faqs as $faq)
            <details class="panel group">
                <summary class="cursor-pointer list-none font-semibold text-ink-950">{{ $faq->question }}</summary>
                <div class="prose-site mt-3 max-w-none text-sm">{!! $faq->answer !!}</div>
            </details>
        @endforeach
    </div>
</section>
@endif

<section class="container-page py-16 md:py-20">
    <div class="glass-strong overflow-hidden rounded-[1.75rem] px-8 py-10 md:flex md:items-center md:justify-between md:gap-8 md:px-12 md:py-14">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-ink-950 md:text-4xl">Request a free consultation</h2>
            <p class="mt-3 max-w-xl text-mist-300">Tell us about your product — or start with a structured brief.</p>
        </div>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row md:mt-0">
            <button type="button" class="btn-primary" data-consult-open>Book a call</button>
            <a href="{{ route('brief') }}" class="btn-ghost">Open project brief</a>
        </div>
    </div>
</section>
@endsection
