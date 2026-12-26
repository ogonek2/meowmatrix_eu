@extends('layouts.site')

@php
    $hasBio = filled(trim(strip_tags((string) $member->bio)));
    $hasShort = filled(trim((string) $member->short_bio));
    $skills = collect($member->technologies ?? [])->filter()->values();
    $socials = collect([
        ['label' => 'LinkedIn', 'url' => $member->linkedin_url],
        ['label' => 'GitHub', 'url' => $member->github_url],
        ['label' => 'Portfolio', 'url' => $member->portfolio_url],
    ])->filter(fn ($item) => filled($item['url']))->values();
    $facts = collect([
        ['label' => 'Experience', 'value' => $member->experience_years ? $member->experience_years.' yrs' : null],
        ['label' => 'Seniority', 'value' => $member->seniority_level ? Str::title($member->seniority_level) : null],
        ['label' => 'Location', 'value' => $member->location],
        ['label' => 'Skills', 'value' => $skills->isNotEmpty() ? $skills->count().' listed' : null],
    ])->filter(fn ($item) => filled($item['value']))->values();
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
            'address' => $member->location ? [
                '@'.'type' => 'PostalAddress',
                'addressLocality' => $member->location,
            ] : null,
            'sameAs' => $socials->pluck('url')->values()->all() ?: null,
            'knowsAbout' => $skills->isNotEmpty() ? $skills->values()->all() : null,
        ]), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
    </script>
@endpush

@section('content')
<section class="team-roster team-profile-page" style="--team-accent: {{ $accent }}; --team-accent-ink: {{ $accentInk }}">
    <div class="team-roster-bg" aria-hidden="true"></div>

    <div class="container-page team-profile-top">
        @include('partials.breadcrumbs')

        <div class="team-profile-hero">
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

                @if($hasShort)
                    <p class="team-profile-lede">{{ $member->short_bio }}</p>
                @endif

                @if($facts->isNotEmpty())
                    <dl class="team-profile-facts">
                        @foreach($facts as $fact)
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

    <div class="container-page team-profile-body">
        <div class="team-profile-main">
            <section class="team-profile-panel" aria-labelledby="about-heading">
                <p class="eyebrow">About</p>
                <h2 id="about-heading" class="team-profile-heading">Biography</h2>
                @if($hasBio)
                    <div class="prose-site team-profile-bio">
                        {!! $member->bio !!}
                    </div>
                @elseif($hasShort)
                    <p class="team-profile-empty-note">A longer biography will appear here when it is added in the EU CMS. The summary above is the published intro for this profile.</p>
                @else
                    <p class="team-profile-empty-note">Profile details for {{ $member->name }} will appear here when published in the EU CMS.</p>
                @endif
            </section>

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

        <aside class="team-profile-aside" aria-label="Profile details">
            <div class="team-profile-panel team-profile-panel--aside">
                <p class="eyebrow">Snapshot</p>
                <h2 class="team-profile-heading">At a glance</h2>
                <ul class="team-profile-snapshot">
                    <li>
                        <span>Role</span>
                        <strong>{{ $member->role }}</strong>
                    </li>
                    @if($member->experience_years)
                        <li>
                            <span>Experience</span>
                            <strong>{{ $member->experience_years }} years</strong>
                        </li>
                    @endif
                    @if($member->seniority_level)
                        <li>
                            <span>Seniority</span>
                            <strong>{{ Str::title($member->seniority_level) }}</strong>
                        </li>
                    @endif
                    @if($member->location)
                        <li>
                            <span>Based</span>
                            <strong>{{ $member->location }}</strong>
                        </li>
                    @endif
                    @if($skills->isNotEmpty())
                        <li>
                            <span>Focus tools</span>
                            <strong>{{ $skills->take(3)->implode(' · ') }}</strong>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="team-profile-panel team-profile-panel--aside">
                <p class="eyebrow">Next step</p>
                <h2 class="team-profile-heading">Work with {{ Str::of($member->name)->before(' ')->toString() ?: 'the team' }}</h2>
                <p class="team-profile-section-note">Tell us about your product — we route intros to the right people on the MEOWMATRIX crew.</p>
                <button type="button" class="btn-primary w-full" data-consult-open>
                    <span>Book a 20-minute intro</span>
                </button>
            </div>
        </aside>
    </div>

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
