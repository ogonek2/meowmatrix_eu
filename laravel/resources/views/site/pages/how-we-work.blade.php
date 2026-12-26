@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-20">
    <p class="eyebrow">{{ __('Process') }}</p>
    <h1 class="display mt-4 max-w-4xl">{{ __('How we work: stack, automation, and') }} <span class="display-accent">{{ __('clarity') }}</span></h1>
    <p class="lede mt-6">{{ __('Discovery before build. Transparent estimates. Ship in milestones with QA, then support for growth.') }}</p>
</section>

<section class="container-page grid gap-4 pb-10 md:grid-cols-3">
    @foreach([
        ['01', __('Discovery'), __('Goals, constraints, users, and success metrics — written down before code.')],
        ['02', __('Architecture'), __('Stack, data model, integrations, and delivery plan with clear milestones.')],
        ['03', __('Build & launch'), __('Implementation, QA, performance, go-live, and a handoff your team can own.')],
    ] as [$n, $t, $d])
        <article class="panel">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent">{{ $n }}</p>
            <h2 class="mt-3 text-xl font-extrabold text-white">{{ $t }}</h2>
            <p class="mt-3 text-sm text-mist-200">{{ $d }}</p>
        </article>
    @endforeach
</section>

<section id="tech" class="container-page py-16">
    <h2 class="section-title">{{ __('Stack we trust') }}</h2>
    <p class="lede mt-4">{{ __('Laravel on the backend; Vue, React, Next.js or Nuxt on the front — chosen for the product, not fashion.') }}</p>
    <div class="mt-8 flex flex-wrap gap-3">
        @foreach(['Laravel','PHP','MySQL','Redis','Vue 3','Nuxt','React','Next.js','Tailwind','Stripe','GA4'] as $tag)
            <span class="border-2 border-black bg-ink-900 px-4 py-2 text-sm font-medium text-mist-100">{{ $tag }}</span>
        @endforeach
    </div>
</section>

<section id="adaptation" class="section-glass py-16">
    <div class="container-page">
        <h2 class="section-title max-w-3xl">{{ __('Fully adapted: mobile, tablet, desktop') }}</h2>
        <p class="lede mt-5">{{ __('Responsive layout, cross-browser checks, and performance in mind — so every visitor gets a consistent experience.') }}</p>
    </div>
</section>

<section class="container-page py-16 md:py-20">
    <div class="glass-strong overflow-hidden rounded-[1.75rem] px-8 py-10 md:flex md:items-center md:justify-between md:px-10 md:py-12">
        <div>
            <h2 class="text-2xl font-extrabold text-white">{{ __('Ready to scope a project?') }}</h2>
            <p class="mt-2 text-mist-200">{{ __('Start with a short call or a structured brief.') }}</p>
        </div>
        <div class="mt-6 flex gap-3 md:mt-0">
            <button type="button" class="btn-primary" data-consult-open>{{ __('Book a call') }}</button>
            <a href="{{ locale_route('brief') }}" class="btn-ghost">{{ __('Open brief') }}</a>
        </div>
    </div>
</section>
@endsection