@extends('layouts.site')

@php
    $skills = collect($profile['technologies']);
    $socials = collect($profile['socials']);
    $hasBio = filled($profile['bio_html']);
    $hasIntro = filled($profile['introduction']);
    $focus = $profile['photo_focus'];
    $firstName = Str::of($member->name)->before(' ')->toString() ?: $member->name;

    $isSparse = ! $hasBio && ! $hasIntro && $skills->isEmpty()
        && blank($profile['work_format'])
        && blank($profile['english_level'])
        && blank($profile['timezone']);

    $heroFacts = collect([
        ['label' => 'Experience', 'value' => $profile['experience_years'] ? $profile['experience_years'].' yrs' : null],
        ['label' => 'Seniority', 'value' => $profile['seniority_level'] ? Str::title($profile['seniority_level']) : null],
        ['label' => 'Location', 'value' => $profile['location']],
    ]);

    if ($isSparse) {
        $heroFacts = $heroFacts->merge([
            ['label' => 'Format', 'value' => $profile['work_format'] ? Str::title($profile['work_format']) : null],
            ['label' => 'English', 'value' => $profile['english_level']],
            ['label' => 'Timezone', 'value' => $profile['timezone']],
        ]);
    }

    $heroFacts = $heroFacts->filter(fn ($item) => filled($item['value']))->values();

    // Sidebar holds complementary detail only — no duplicate hero chips.
    $asideFacts = $isSparse
        ? collect()
        : collect([
            ['label' => 'Format', 'value' => $profile['work_format'] ? Str::title($profile['work_format']) : null],
            ['label' => 'English', 'value' => $profile['english_level']],
            ['label' => 'Timezone', 'value' => $profile['timezone']],
            ['label' => 'Focus tools', 'value' => $skills->isNotEmpty() ? $skills->take(3)->implode(' · ') : null],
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
            'image' => $member->photoUrl() ? site_url($member->photoUrl()) : null,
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
    class="team-roster team-profile-page {{ $isSparse ? 'team-profile-page--sparse' : '' }}"
    style="--team-accent: {{ $accent }}; --team-accent-ink: {{ $accentInk }}; --photo-x: {{ $focus['x'] }}%; --photo-y: {{ $focus['y'] }}%; --photo-zoom: {{ $focus['zoom'] }}"
>
    <div class="team-roster-bg" aria-hidden="true"></div>

    <div class="container-page team-profile-top">
        @include('partials.breadcrumbs')

        <div class="team-profile-hero {{ $isSparse ? 'team-profile-hero--sparse' : '' }}">
            <div class="team-profile-portrait">
                <span class="team-profile-portrait-frame" aria-hidden="true"></span>
                @if($member->photoUrl())
                    <img
                        src="{{ $member->photoUrl() }}"
                        alt="{{ $member->name }}"
                        class="team-profile-photo"
                        width="640"
                        height="800"
                        loading="eager"
                        decoding="async"
                    >
                @else
                    <span class="team-profile-photo-fallback" aria-hidden="true">{{ Str::substr($member->name, 0, 1) }}</span>
                @endif
                <span class="team-profile-badge" aria-hidden="true">MM</span>
            </div>

            <div class="team-profile-identity">
                <p class="eyebrow">Team profile</p>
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
                    <div class="team-profile-socials" aria-label="Profiles">
                        @foreach($socials as $social)
                            <a href="{{ $social['url'] }}" class="team-profile-social" target="_blank" rel="noopener noreferrer">
                                {{ $social['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="team-profile-actions">
                    <button type="button" class="btn-primary" data-consult-open>
                        <span>Contact the studio</span>
                    </button>
                    <a href="{{ route('team.index') }}" class="btn-ghost">All teammates</a>
                </div>
            </div>
        </div>
    </div>

    @if($hasBio || $skills->isNotEmpty() || $relatedCases->isNotEmpty() || $showAside)
        <div class="container-page team-profile-body {{ $showAside ? '' : 'team-profile-body--single' }}">
            <div class="team-profile-main">
                @if($hasBio)
                    <section class="team-profile-panel" aria-labelledby="about-heading">
                        <p class="eyebrow">About</p>
                        <h2 id="about-heading" class="team-profile-heading">Biography</h2>
                        <div class="prose-site team-profile-bio">
                            {!! $profile['bio_html'] !!}
                        </div>
                    </section>
                @endif

                @if($skills->isNotEmpty())
                    <section class="team-profile-panel" aria-labelledby="skills-heading">
                        <p class="eyebrow">Stack</p>
                        <h2 id="skills-heading" class="team-profile-heading">Skills & technologies</h2>
                        <ul class="team-profile-skills">
                            @foreach($skills as $skill)
                                <li>{{ $skill }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if($relatedCases->isNotEmpty())
                    <section class="team-profile-panel" aria-labelledby="cases-heading">
                        <p class="eyebrow">Overlap</p>
                        <h2 id="cases-heading" class="team-profile-heading">Related studio cases</h2>
                        <p class="team-profile-section-note">Cases that share technologies listed on this profile.</p>
                        <div class="team-profile-cases">
                            @foreach($relatedCases as $case)
                                <a href="{{ route('cases.show', $case->slug) }}" class="team-profile-case">
                                    @if($case->imageUrl())
                                        <img src="{{ $case->imageUrl() }}" alt="" class="team-profile-case-image" loading="lazy">
                                    @endif
                                    <span class="team-profile-case-copy">
                                        <span class="team-profile-case-meta">{{ $case->category ?: 'Case' }}</span>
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
                <aside class="team-profile-aside" aria-label="Profile details">
                    @if($asideFacts->isNotEmpty())
                        <div class="team-profile-panel team-profile-panel--aside">
                            <p class="eyebrow">Details</p>
                            <h2 class="team-profile-heading">Working style</h2>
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

                    <div class="team-profile-panel team-profile-panel--aside team-profile-panel--cta">
                        <p class="eyebrow">Next step</p>
                        <h2 class="team-profile-heading">Work with {{ $firstName }}</h2>
                        <p class="team-profile-section-note">Tell us about your product — we route intros to the right people on the MEOWMATRIX crew.</p>
                        <button type="button" class="btn-primary w-full" data-consult-open>
                            <span>Book a 20-minute intro</span>
                        </button>
                    </div>
                </aside>
            @endif
        </div>
    @else
        <div class="container-page team-profile-sparse-cta">
            <div class="team-profile-panel team-profile-panel--cta">
                <p class="eyebrow">Next step</p>
                <h2 class="team-profile-heading">Meet {{ $firstName }} through the studio</h2>
                <p class="team-profile-section-note">Public detail for this teammate is limited. Share your brief and we will connect you with the right specialists.</p>
                <div class="team-profile-actions">
                    <button type="button" class="btn-primary" data-consult-open>
                        <span>Book a 20-minute intro</span>
                    </button>
                    <a href="{{ route('brief') }}" class="btn-ghost">Send a brief</a>
                </div>
            </div>
        </div>
    @endif

    @if($peers->count() > 1)
        <div class="container-page team-profile-nav-wrap">
            <nav class="team-profile-nav" aria-label="Other teammates">
                <div class="team-profile-nav-head">
                    <p class="eyebrow">Crew</p>
                    <h2 class="team-profile-heading">More teammates</h2>
                </div>

                <div class="team-profile-nav-controls">
                    @if($previous)
                        <a href="{{ route('team.show', $previous->slug) }}" class="team-profile-nav-dir">
                            <span class="team-profile-nav-dir-label">Previous</span>
                            <span class="team-profile-nav-dir-name">{{ $previous->name }}</span>
                        </a>
                    @endif
                    @if($next)
                        <a href="{{ route('team.show', $next->slug) }}" class="team-profile-nav-dir team-profile-nav-dir--next">
                            <span class="team-profile-nav-dir-label">Next</span>
                            <span class="team-profile-nav-dir-name">{{ $next->name }}</span>
                        </a>
                    @endif
                </div>

                <div class="team-profile-peer-rail" role="list">
                    @foreach($peers as $peer)
                        <a
                            href="{{ route('team.show', $peer->slug) }}"
                            class="team-profile-peer {{ $peer->id === $member->id ? 'is-current' : '' }}"
                            role="listitem"
                            @if($peer->id === $member->id) aria-current="page" @endif
                        >
                            @if($peer->photoUrl())
                                <img src="{{ $peer->photoUrl() }}" alt="" class="team-profile-peer-photo" loading="lazy">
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
        </div>
    @endif

    <div class="container-page pb-16 md:pb-20">
        <div class="cta-band">
            <div>
                <p class="eyebrow">Contact</p>
                <h2 class="section-title mt-3">Ready to brief the team?</h2>
                <p class="lede mt-4">Share goals, constraints and timeline — we will match you with the right specialists.</p>
            </div>
            <div class="mt-6 flex flex-wrap gap-3 md:mt-0">
                <button type="button" class="btn-primary" data-consult-open><span>Contact us</span></button>
                <a href="{{ route('brief') }}" class="btn-ghost">Send a brief</a>
            </div>
        </div>
    </div>
</section>
@endsection
