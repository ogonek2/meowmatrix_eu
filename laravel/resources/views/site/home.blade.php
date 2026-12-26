@extends('layouts.site')

@section('content')
<section class="container-page grid items-center gap-10 py-16 md:grid-cols-[1.2fr_0.8fr] md:py-24">
    <div class="fade-up">
        <p class="eyebrow">European web & product studio</p>
        <h1 class="display mt-5">We bring digital ideas to life in Europe</h1>
        <p class="lede mt-6">
            Strategy, design and development in one orbit. A Ukrainian team working with European product teams
            to ship websites, platforms and launch materials that convert and age well.
        </p>
        <div class="mt-10 flex flex-col gap-3 sm:flex-row">
            <button type="button" class="btn-primary" data-consult-open>Book a 20-minute intro call</button>
            <a href="{{ route('how-we-work') }}" class="btn-ghost">See our process</a>
        </div>
    </div>
    <div class="fade-up-delay flex justify-center md:justify-end">
        <img src="/images/logo-white-nobg.svg" alt="MEOWMATRIX badger logo" class="h-56 w-auto opacity-90 md:h-80">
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
    <div class="mt-10 flex flex-wrap gap-x-6 gap-y-3 font-mono text-sm uppercase tracking-[0.16em] text-mist-300">
        @foreach(['SaaS','Fintech','Web3','Culture & Arts','E-commerce','Healthtech'] as $label)
            <span>{{ $label }}</span>
        @endforeach
    </div>
</section>

<section class="container-page py-10">
    <div class="mb-10 flex items-end justify-between gap-6">
        <div>
            <p class="eyebrow">Services</p>
            <h2 class="section-title mt-3">What we build</h2>
        </div>
        <a href="{{ route('services.index') }}" class="btn-ghost">All services</a>
    </div>
    <div class="grid gap-5 md:grid-cols-2">
        @forelse($services as $service)
            <a href="{{ route('services.show', $service->slug) }}" class="panel group transition hover:border-sky-400/40">
                <p class="font-mono text-xs text-sky-400">{{ $service->icon ?: 'service' }}</p>
                <h3 class="mt-3 text-xl font-semibold text-white group-hover:text-sky-400">{{ $service->title }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-mist-300">{{ \Illuminate\Support\Str::limit(strip_tags($service->lead ?: $service->description), 140) }}</p>
                @if($service->children->isNotEmpty())
                    <p class="mt-4 font-mono text-xs text-mist-300">{{ $service->children->count() }} related offers</p>
                @endif
            </a>
        @empty
            <p class="text-mist-300">Services will appear here once the CMS is seeded.</p>
        @endforelse
    </div>
</section>

@if($cases->isNotEmpty())
<section class="container-page py-16">
    <div class="mb-10 flex items-end justify-between gap-6">
        <div>
            <p class="eyebrow">Cases</p>
            <h2 class="section-title mt-3">Selected work</h2>
        </div>
        <a href="{{ route('cases.index') }}" class="btn-ghost">All cases</a>
    </div>
    <div class="grid gap-5 md:grid-cols-3">
        @foreach($cases as $case)
            <a href="{{ route('cases.show', $case->slug) }}" class="panel overflow-hidden p-0">
                @if($case->imageUrl())
                    <img src="{{ $case->imageUrl() }}" alt="" class="aspect-[16/10] w-full object-cover" loading="lazy">
                @else
                    <div class="aspect-[16/10] bg-ink-800"></div>
                @endif
                <div class="p-5">
                    <p class="font-mono text-xs uppercase tracking-wider text-sky-400">{{ $case->category ?: 'Case' }}</p>
                    <h3 class="mt-2 text-lg font-semibold text-white">{{ $case->title }}</h3>
                    <p class="mt-2 text-sm text-mist-300">{{ \Illuminate\Support\Str::limit(strip_tags($case->description), 100) }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<section class="border-y border-white/10 bg-ink-900/40 py-16">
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
                <span class="rounded-md border border-white/15 px-4 py-2 font-mono text-sm text-mist-200">{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

@if($testimonials->isNotEmpty())
<section class="container-page py-20">
    <p class="eyebrow">Testimonials</p>
    <h2 class="section-title mt-3">Client feedback</h2>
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
    <div class="mb-10 flex items-end justify-between">
        <div>
            <p class="eyebrow">Team</p>
            <h2 class="section-title mt-3">A senior, product-minded crew</h2>
        </div>
        <a href="{{ route('team.index') }}" class="btn-ghost">Meet the team</a>
    </div>
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($team as $member)
            <a href="{{ $member->show_on_detail_page ? route('team.show', $member->slug) : route('team.index') }}" class="panel text-center">
                @if($member->photoUrl())
                    <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-24 w-24 rounded-full object-cover" loading="lazy">
                @else
                    <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-ink-800 font-mono text-xl" style="color: {{ $member->color }}">{{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}</div>
                @endif
                <h3 class="mt-4 font-semibold text-white">{{ $member->name }}</h3>
                <p class="mt-1 font-mono text-xs uppercase tracking-wider text-sky-400">{{ $member->role }}</p>
            </a>
        @endforeach
    </div>
</section>
@endif

@if($faqs->isNotEmpty())
<section class="container-page py-16">
    <div class="mb-8 flex items-end justify-between">
        <div>
            <p class="eyebrow">FAQ</p>
            <h2 class="section-title mt-3">Common questions</h2>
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
    <div class="panel flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-3xl font-semibold text-white">Request a free consultation</h2>
            <p class="mt-2 text-mist-300">Tell us about your product — or start with a structured brief.</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row">
            <button type="button" class="btn-primary" data-consult-open>Book a call</button>
            <a href="{{ route('brief') }}" class="btn-ghost">Open project brief</a>
        </div>
    </div>
</section>
@endsection
