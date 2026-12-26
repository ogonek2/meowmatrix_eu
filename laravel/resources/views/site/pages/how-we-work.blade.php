@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-24">
    <p class="eyebrow">Process</p>
    <h1 class="display mt-4 max-w-4xl">How we work: stack, automation, and clarity</h1>
    <p class="lede mt-6">Discovery before build. Transparent estimates. Ship in milestones with QA, then support for growth.</p>
</section>

<section class="container-page grid gap-4 pb-10 md:grid-cols-3">
    @foreach([
        ['01','Discovery','Goals, constraints, users, and success metrics — written down before code.', 'tone-orange'],
        ['02','Architecture','Stack, data model, integrations, and delivery plan with clear milestones.', 'tone-teal'],
        ['03','Build & launch','Implementation, QA, performance, go-live, and a handoff your team can own.', 'tone-yellow'],
    ] as [$n,$t,$d,$tone])
        <article class="service-tile {{ $tone }} min-h-[220px]">
            <div>
                <p class="service-tile-index">{{ $n }}</p>
                <h2 class="service-tile-title">{{ $t }}</h2>
                <p class="mt-4 text-sm leading-relaxed text-ink-950/75">{{ $d }}</p>
            </div>
        </article>
    @endforeach
</section>

<section id="tech" class="container-page py-16">
    <h2 class="section-title">Stack we trust</h2>
    <p class="lede mt-4">Laravel on the backend; Vue, React, Next.js or Nuxt on the front — chosen for the product, not fashion.</p>
    <div class="mt-8 flex flex-wrap gap-3">
        @foreach(['Laravel','PHP','MySQL','Redis','Vue 3','Nuxt','React','Next.js','Tailwind','Stripe','GA4'] as $tag)
            <span class="rounded-md border border-white/15 px-4 py-2 font-mono text-sm">{{ $tag }}</span>
        @endforeach
    </div>
</section>

<section id="adaptation" class="border-y border-white/10 bg-ink-900/60 py-16">
    <div class="container-page">
        <h2 class="section-title max-w-3xl">Fully adapted: mobile, tablet, desktop</h2>
        <p class="lede mt-5">Responsive layout, cross-browser checks, and performance in mind — so every visitor gets a consistent experience.</p>
    </div>
</section>

<section class="container-page py-20">
    <div class="overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-accent/20 via-ink-900 to-card-lime/10 p-8 md:flex md:items-center md:justify-between md:p-10">
        <div>
            <h2 class="text-2xl font-bold text-white">Ready to scope a project?</h2>
            <p class="mt-2 text-mist-300">Start with a short call or a structured brief.</p>
        </div>
        <div class="mt-6 flex gap-3 md:mt-0">
            <button type="button" class="btn-primary" data-consult-open>Book a call</button>
            <a href="{{ route('brief') }}" class="btn-ghost">Open brief</a>
        </div>
    </div>
</section>
@endsection
