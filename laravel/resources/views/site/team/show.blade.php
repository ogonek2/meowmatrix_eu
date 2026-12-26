@extends('layouts.site')

@php
    $skills = collect($profile['technologies']);
    $socials = collect($profile['socials']);
    $hasBio = filled($profile['bio_html']);
    $hasIntro = filled($profile['introduction']);
    $firstName = Str::of($member->name)->before(' ')->toString() ?: $member->name;
    $cutout = $member->cutoutPhotoUrl();

    $isSparse = ! $hasBio && ! $hasIntro && $skills->isEmpty()
        && blank($profile['work_format'])
        && blank($profile['english_level'])
        && blank($profile['timezone']);

    $heroFacts = collect([
        ['label' => __('Experience'), 'value' => $profile['experience_years'] ? __(':count yrs', ['count' => $profile['experience_years']]) : null],
        ['label' => __('Seniority'), 'value' => $profile['seniority_level'] ? __(Str::lower($profile['seniority_level'])) : null],
        ['label' => __('Location'), 'value' => $profile['location']],
    ]);

    if ($isSparse) {
        $heroFacts = $heroFacts->merge([
            ['label' => __('Format'), 'value' => $profile['work_format'] ? __(Str::lower($profile['work_format'])) : null],
            ['label' => __('English'), 'value' => $profile['english_level']],
            ['label' => __('Timezone'), 'value' => $profile['timezone']],
        ]);
    }

    $heroFacts = $heroFacts->filter(fn ($item) => filled($item['value']))->values();

    $asideFacts = $isSparse
        ? collect()
        : collect([
            ['label' => __('Format'), 'value' => $profile['work_format'] ? __(Str::lower($profile['work_format'])) : null],
            ['label' => __('English'), 'value' => $profile['english_level']],
            ['label' => __('Timezone'), 'value' => $profile['timezone']],
            ['label' => __('Focus tools'), 'value' => $skills->isNotEmpty() ? $skills->take(3)->implode(' · ') : null],
        ])->filter(fn ($item) => filled($item['value']))->values();

    $showAside = ! $isSparse && ($asideFacts->isNotEmpty() || $socials->isNotEmpty() || $hasBio || $skills->isNotEmpty());
@endphp

@push('head')
    <script type="application/ld+json">
        {!! json_encode(array_filter([
            '@'.'context' => 'https://schema.org',
            '@'.'type' => 'Person',
            'name' => $member->name,
            'jobTitle' => $member->role,
            'description' => $seo['description'] ?? null,
            'image' => $cutout ? site_url($cutout) : ($member->photoUrl() ? site_url($member->photoUrl()) : null),
            'url' => site_url('/team/'.$member->slug),
            'worksFor' => [
                '@'.'type' => 'Organization',
                'name' => config('meowmatrix.site_name', 'MEOWMATRIX'),
                'url' => site_url('/'),
            ],
            'address' => $profile['location'] ? [
                '@'.'type' => 'PostalAddress',
                'addressLocality' => $profile['location'],
            ] : null,
            'sameAs' => $socials->pluck('url')->values()->all() ?: null,
            'knowsAbout' => $skills->isNotEmpty() ? $skills->values()->all() : null,
        ]), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')
<section
    class="team-profile-page {{ $isSparse ? 'team-profile-page--sparse' : '' }}"
    data-team-profile
    style="--team-accent: {{ $accent }}; --team-accent-ink: {{ $accentInk }}"
>
    <div class="team-profile-atmosphere" data-parallax-bg aria-hidden="true"></div>

    <div class="container-page team-profile-shell">
        <div class="team-profile-reveal">
            @include('partials.breadcrumbs')
        </div>

        <div class="team-profile-stage {{ $isSparse ? 'team-profile-stage--sparse' : '' }}">
            <p class="team-profile-ghost" data-parallax-ghost aria-hidden="true">{{ $firstName }}</p>

            <div class="team-profile-cutout team-profile-reveal" data-parallax-portrait>
                @if($cutout)
                    <img
                        src="{{ $cutout }}"
                        alt="{{ $member->name }}"
                        class="team-profile-cutout-img"
                        width="640"
                        height="960"
                        loading="eager"
                        decoding="async"
                    >
                @else
                    <span class="team-profile-cutout-fallback" aria-hidden="true">{{ Str::substr($member->name, 0, 1) }}</span>
                @endif
            </div>

            <div class="team-profile-identity team-profile-reveal" data-parallax-copy>
                <p class="team-profile-kicker">{{ __('Team') }}</p>
                <p class="team-profile-role">{{ $member->role }}</p>
                <h1 class="team-profile-name">{{ $member->name }}</h1>

                @if($hasIntro)
                    <p class="team-profile-lede">{{ $profile['introduction'] }}</p>
                @endif

                @if($heroFacts->isNotEmpty())
                    <dl class="team-profile-facts">
                        @foreach($heroFacts as $fact)
                            <div class="team-profile-fact">
                                <dt>{{ $fact['label'] }}</dt>
                                <dd>{{ $fact['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                @if($socials->isNotEmpty())
                    <div class="team-profile-socials" aria-label="{{ __('Profiles') }}">
                        @foreach($socials as $social)
                            <a href="{{ $social['url'] }}" class="team-profile-social" target="_blank" rel="noopener noreferrer">
                                {{ $social['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="team-profile-actions">
                    <button type="button" class="btn-primary" data-consult-open>
                        <span>{{ __('Contact the studio') }}</span>
                    </button>
                    <a href="{{ locale_route('team.index') }}" class="btn-ghost">{{ __('All teammates') }}</a>
                </div>
            </div>
        </div>

        @if($hasBio || $skills->isNotEmpty() || $relatedCases->isNotEmpty() || $showAside)
            <div class="team-profile-body {{ $showAside ? '' : 'team-profile-body--single' }}">
                <div class="team-profile-main">
                    @if($hasBio)
                        <section class="team-profile-block team-profile-reveal" aria-labelledby="about-heading">
                            <p class="team-profile-kicker">{{ __('About') }}</p>
                            <h2 id="about-heading" class="team-profile-heading">{{ __('Biography') }}</h2>
                            <div class="prose-site team-profile-bio">
                                {!! $profile['bio_html'] !!}
                            </div>
                        </section>
                    @endif

                    @if($skills->isNotEmpty())
                        <section class="team-profile-block team-profile-reveal" aria-labelledby="skills-heading">
                            <p class="team-profile-kicker">{{ __('Stack') }}</p>
                            <h2 id="skills-heading" class="team-profile-heading">{{ __('Skills & technologies') }}</h2>
                            <ul class="team-profile-skills">
                                @foreach($skills as $skill)
                                    <li>{{ $skill }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if($relatedCases->isNotEmpty())
                        <section class="team-profile-block team-profile-reveal" aria-labelledby="cases-heading">
                            <p class="team-profile-kicker">{{ __('Overlap') }}</p>
                            <h2 id="cases-heading" class="team-profile-heading">{{ __('Related studio cases') }}</h2>
                            <p class="team-profile-section-note">{{ __('Cases that share technologies listed on this profile.') }}</p>
                            <div class="team-profile-cases">
                                @foreach($relatedCases as $case)
                                    <a href="{{ locale_route('cases.show', $case->slug) }}" class="team-profile-case">
                                        @if($case->imageUrl())
                                            <img src="{{ $case->imageUrl() }}" alt="" class="team-profile-case-image" loading="lazy">
                                        @endif
                                        <span class="team-profile-case-copy">
                                            <span class="team-profile-case-meta">{{ $case->category ?: __('Case') }}</span>
                                            <span class="team-profile-case-title">{{ $case->title }}</span>
                                            @if($case->client_name)
                                                <span class="team-profile-case-client">{{ $case->client_name }}</span>
                                            @endif
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                @if($showAside)
                    <aside class="team-profile-aside" aria-label="{{ __('Profile details') }}">
                        @if($asideFacts->isNotEmpty())
                            <div class="team-profile-block team-profile-reveal">
                                <p class="team-profile-kicker">{{ __('Details') }}</p>
                                <h2 class="team-profile-heading">{{ __('Working style') }}</h2>
                                <ul class="team-profile-snapshot">
                                    @foreach($asideFacts as $fact)
                                        <li>
                                            <span>{{ $fact['label'] }}</span>
                                            <strong>{{ $fact['value'] }}</strong>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="team-profile-block team-profile-block--cta team-profile-reveal">
                            <p class="team-profile-kicker">{{ __('Next step') }}</p>
                            <h2 class="team-profile-heading">{{ __('Work with :name', ['name' => $firstName]) }}</h2>
                            <p class="team-profile-section-note">{{ __('Tell us about your product — we route intros to the right people on the MEOWMATRIX crew.') }}</p>
                            <button type="button" class="btn-primary" data-consult-open>
                                <span>{{ __('Book a 20-minute intro') }}</span>
                            </button>
                        </div>
                    </aside>
                @endif
            </div>
        @else
            <div class="team-profile-block team-profile-block--cta team-profile-sparse-cta team-profile-reveal">
                <p class="team-profile-kicker">{{ __('Next step') }}</p>
                <h2 class="team-profile-heading">{{ __('Meet :name through the studio', ['name' => $firstName]) }}</h2>
                <p class="team-profile-section-note">{{ __('Share your brief and we will connect you with the right specialists.') }}</p>
                <div class="team-profile-actions">
                    <button type="button" class="btn-primary" data-consult-open>
                        <span>{{ __('Book a 20-minute intro') }}</span>
                    </button>
                    <a href="{{ locale_route('brief') }}" class="btn-ghost">{{ __('Send a brief') }}</a>
                </div>
            </div>
        @endif

        @if($peers->count() > 1)
            <nav class="team-profile-nav team-profile-reveal" aria-label="{{ __('Other teammates') }}">
                <div class="team-profile-nav-head">
                    <p class="team-profile-kicker">{{ __('Crew') }}</p>
                    <h2 class="team-profile-heading">{{ __('More teammates') }}</h2>
                </div>

                <div class="team-profile-nav-controls">
                    @if($previous)
                        <a href="{{ locale_route('team.show', $previous->slug) }}" class="team-profile-nav-dir">
                            <span class="team-profile-nav-dir-label">{{ __('Previous') }}</span>
                            <span class="team-profile-nav-dir-name">{{ $previous->name }}</span>
                        </a>
                    @endif
                    @if($next)
                        <a href="{{ locale_route('team.show', $next->slug) }}" class="team-profile-nav-dir team-profile-nav-dir--next">
                            <span class="team-profile-nav-dir-label">{{ __('Next') }}</span>
                            <span class="team-profile-nav-dir-name">{{ $next->name }}</span>
                        </a>
                    @endif
                </div>

                <div class="team-profile-peer-rail" role="list">
                    @foreach($peers as $peer)
                        <a
                            href="{{ locale_route('team.show', $peer->slug) }}"
                            class="team-profile-peer {{ $peer->id === $member->id ? 'is-current' : '' }}"
                            role="listitem"
                            @if($peer->id === $member->id) aria-current="page" @endif
                        >
                            @if($peer->cutoutPhotoUrl())
                                <span class="team-profile-peer-media">
                                    <img src="{{ $peer->cutoutPhotoUrl() }}" alt="" class="team-profile-peer-photo" loading="lazy">
                                </span>
                            @else
                                <span class="team-profile-peer-fallback" aria-hidden="true">{{ Str::substr($peer->name, 0, 1) }}</span>
                            @endif
                            <span class="team-profile-peer-copy">
                                <span class="team-profile-peer-role">{{ $peer->role }}</span>
                                <span class="team-profile-peer-name">{{ $peer->name }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </nav>
        @endif

        <div class="team-profile-footer-cta team-profile-reveal">
            <div>
                <p class="team-profile-kicker">{{ __('Contact') }}</p>
                <h2 class="team-profile-heading">{{ __('Ready to brief the team?') }}</h2>
                <p class="team-profile-section-note">{{ __('Share goals, constraints and timeline — we will match you with the right specialists.') }}</p>
            </div>
            <div class="team-profile-actions">
                <button type="button" class="btn-primary" data-consult-open><span>{{ __('Contact us') }}</span></button>
                <a href="{{ locale_route('brief') }}" class="btn-ghost">{{ __('Send a brief') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection