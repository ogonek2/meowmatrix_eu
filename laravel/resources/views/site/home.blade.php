@extends('layouts.site')

@php
    $tones = ['tone-orange', 'tone-yellow', 'tone-lime', 'tone-teal', 'tone-lavender'];
@endphp

@section('content')
<section class="container-page grid items-center gap-12 py-14 md:grid-cols-[1.15fr_0.85fr] md:py-20 lg:gap-16">
    <div class="fade-up">
        <p class="eyebrow">European web & product studio</p>
        <h1 class="display mt-6">
            We bring digital ideas
            <span class="text-accent"> to life in Europe</span>
        </h1>
        <p class="lede mt-6">
            Strategy, design and development in one orbit. A Ukrainian team working with European product teams
            to ship websites, platforms and launch materials that convert and age well.
        </p>
        <div class="mt-10 flex flex-col items-start gap-6 sm:flex-row sm:items-center">
            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="button" class="btn-primary" data-consult-open>Book a 20-minute intro call</button>
                <a href="{{ route('how-we-work') }}" class="btn-ghost">See our process</a>
            </div>
            @include('partials.orbit-cta', ['label' => 'Send request'])
        </div>
    </div>

    <div class="fade-up-delay">
        <div class="hero-stage hero-stage-grid relative aspect-[4/5] max-h-[560px] w-full sm:aspect-square">
            <div class="absolute inset-0 bg-gradient-to-br from-accent/25 via-transparent to-card-teal/20"></div>
            <div class="absolute left-5 top-5 rounded-2xl bg-card-yellow px-4 py-2 font-mono text-xs font-bold uppercase tracking-[0.14em] text-ink-950 shadow-lg md:left-7 md:top-7">
                MEOWMATRIX
            </div>
            <div class="absolute bottom-6 left-5 right-5 top-20 flex items-center justify-center md:bottom-8 md:left-8 md:right-8 md:top-24">
                <div class="relative flex h-full w-full items-center justify-center rounded-[1.5rem] border border-white/10 bg-ink-950/70 p-6 backdrop-blur-sm">
                    <img
                        src="/images/badger-logo.png"
                        alt="MEOWMATRIX badger logo"
                        class="max-h-full w-auto max-w-[90%] object-contain drop-shadow-[0_20px_50px_rgba(209,72,54,0.35)]"
                        width="505"
                        height="243"
                    >
                </div>
            </div>
            <div class="absolute bottom-5 right-5 rounded-xl bg-card-teal px-3 py-2 font-mono text-[11px] font-bold uppercase tracking-wider text-ink-950 md:bottom-7 md:right-7">
                Build · Ship · Grow
            </div>
        </div>
    </div>
</section>

<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        @for($i = 0; $i < 12; $i++)
            <span>Web development</span>
            <span>E-commerce</span>
            <span>Product platforms</span>
        @endfor
    </div>
</div>

<section class="container-page py-20">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <h2 class="section-title max-w-xl">Trusted by teams building in Europe</h2>
        <p class="lede">SaaS, fintech, culture, health and commerce — clarity and speed over noise.</p>
    </div>
    <div class="mt-10 flex flex-wrap gap-x-8 gap-y-3 font-mono text-sm uppercase tracking-[0.16em] text-mist-300">
        @foreach(['SaaS','Fintech','Web3','Culture & Arts','E-commerce','Healthtech'] as $label)
            <span>{{ $label }}</span>
        @endforeach
    </div>
</section>

<section class="container-page py-10">
    <div class="mb-12 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">Services</p>
            <h2 class="section-title mt-4">What we build</h2>
            <p class="lede mt-4">Product-minded delivery for European teams.</p>
        </div>
        <a href="{{ route('services.index') }}" class="btn-ghost shrink-0">All services</a>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($services as $service)
            @php $tone = $tones[$loop->index % count($tones)]; @endphp
            <a href="{{ route('services.show', $service->slug) }}" class="service-tile {{ $tone }}">
                <div>
                    <p class="service-tile-index">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</p>
                    <h3 class="service-tile-title">{{ $service->title }}</h3>
                </div>
                <div class="service-tile-tags">
                    @if($service->children->isNotEmpty())
                        @foreach($service->children->take(3) as $child)
                            <span>#{{ \Illuminate\Support\Str::slug(\Illuminate\Support\Str::limit($child->title, 18, ''), '') }}</span>
                        @endforeach
                    @else
                        <span>#product</span>
                        <span>#europe</span>
                    @endif
                </div>
                <span class="service-tile-icon">
                    @include('partials.service-icon', ['name' => $service->icon, 'class' => 'h-full w-full'])
                </span>
            </a>
        @empty
            <p class="text-mist-300">Services will appear here once the CMS is seeded.</p>
        @endforelse
    </div>
</section>

@if($cases->isNotEmpty())
<section class="container-page py-16">
    <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">Cases</p>
            <h2 class="section-title mt-4">Selected work</h2>
        </div>
        <a href="{{ route('cases.index') }}" class="btn-ghost">All cases</a>
    </div>
    <div class="grid gap-5 md:grid-cols-3">
        @foreach($cases as $case)
            <a href="{{ route('cases.show', $case->slug) }}" class="group overflow-hidden rounded-2xl border border-white/10 bg-ink-900 transition hover:-translate-y-1 hover:border-accent/40">
                @if($case->imageUrl())
                    <img src="{{ $case->imageUrl() }}" alt="" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                @else
                    <div class="aspect-[16/10] bg-gradient-to-br from-accent/40 to-card-teal/30"></div>
                @endif
                <div class="p-5">
                    <p class="font-mono text-xs uppercase tracking-wider text-accent">{{ $case->category ?: 'Case' }}</p>
                    <h3 class="mt-2 text-lg font-bold text-white">{{ $case->title }}</h3>
                    <p class="mt-2 text-sm text-mist-300">{{ \Illuminate\Support\Str::limit(strip_tags($case->description), 100) }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="border-y border-white/10 bg-ink-900/60 py-16">
    <div class="container-page grid gap-10 lg:grid-cols-2 lg:items-center">
        <div>
            <h2 class="section-title">Why Laravel + Vue.js</h2>
            <p class="lede mt-5">
                Stable backends, clear admin panels, and maintainable front-ends — so your product runs without constant developer involvement.
            </p>
            <a href="{{ route('how-we-work') }}" class="btn-ghost mt-8">How we work</a>
        </div>
        <div class="flex flex-wrap gap-3">
            @foreach(['Laravel','Vue 3','React','Next.js','Nuxt','Automation','Admin / CMS'] as $tag)
                <span class="rounded-md border border-white/15 bg-ink-950/40 px-4 py-2 font-mono text-sm text-mist-200">{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

@if($testimonials->isNotEmpty())
<section class="container-page py-20">
    <p class="eyebrow">Testimonials</p>
    <h2 class="section-title mt-4">Client feedback</h2>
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
<section class="container-page py-16">
    <div class="mb-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="eyebrow">Team</p>
            <h2 class="section-title mt-4">A senior, product-minded crew</h2>
        </div>
        <a href="{{ route('team.index') }}" class="btn-ghost">Meet the team</a>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($team as $member)
            <a href="{{ $member->show_on_detail_page ? route('team.show', $member->slug) : route('team.index') }}" class="panel text-center transition hover:-translate-y-1 hover:border-accent/40">
                @if($member->photoUrl())
                    <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-24 w-24 rounded-full object-cover" loading="lazy">
                @else
                    <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-ink-800 font-mono text-xl" style="color: {{ $member->color }}">{{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}</div>
                @endif
                <h3 class="mt-4 font-semibold text-white">{{ $member->name }}</h3>
                <p class="mt-1 font-mono text-xs uppercase tracking-wider text-accent">{{ $member->role }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

@if($faqs->isNotEmpty())
<section class="container-page py-16">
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
                <summary class="cursor-pointer list-none font-semibold text-white">{{ $faq->question }}</summary>
                <div class="prose prose-invert mt-3 max-w-none text-sm text-mist-300">{!! $faq->answer !!}</div>
            </details>
        @endforeach
    </div>
</section>
@endif

<section class="container-page py-20">
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-accent/25 via-ink-900 to-card-teal/15 p-8 md:flex md:items-center md:justify-between md:gap-8 md:p-12">
        <div>
            <h2 class="text-3xl font-bold tracking-tight text-white md:text-4xl">Request a free consultation</h2>
            <p class="mt-3 max-w-xl text-mist-200">Tell us about your product — or start with a structured brief.</p>
        </div>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row md:mt-0">
            <button type="button" class="btn-primary" data-consult-open>Book a call</button>
            <a href="{{ route('brief') }}" class="btn-ghost">Open project brief</a>
        </div>
    </div>
</section>
@endsection
