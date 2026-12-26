@php
    $asLink = $asLink ?? true;
    $href = $member->show_on_detail_page
        ? route('team.show', $member->slug)
        : ($linkFallback ?? route('team.index'));
    $accent = team_safe_accent($member->color ?? null);
    $accentInk = team_accent_ink($accent);
    $variant = $variant ?? 'roster';
    $showBio = $showBio ?? false;
    $showLocation = $showLocation ?? false;
    $photoLoading = $photoLoading ?? 'eager';
@endphp

@if($asLink)
<a href="{{ $href }}" class="team-card team-card--{{ $variant }}" style="--team-accent: {{ $accent }}; --team-accent-ink: {{ $accentInk }}">
@else
<div class="team-card team-card--{{ $variant }}" style="--team-accent: {{ $accent }}; --team-accent-ink: {{ $accentInk }}">
@endif
    <span class="team-card-glow" aria-hidden="true"></span>
    <span class="team-card-frame" aria-hidden="true"></span>
    <span class="team-card-media">
        @if($member->photoUrl())
            <img
                src="{{ $member->photoUrl() }}"
                alt="{{ $member->name }}"
                class="team-card-photo"
                loading="{{ $photoLoading }}"
                decoding="async"
                width="480"
                height="600"
            >
        @else
            <span class="team-card-fallback">{{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}</span>
        @endif
        <span class="team-card-scan" aria-hidden="true"></span>
    </span>
    <span class="team-card-body">
        <span class="team-card-role">{{ $member->role }}</span>
        @if($variant === 'hero')
            <h1 class="team-card-name">{{ $member->name }}</h1>
        @else
            <span class="team-card-name">{{ $member->name }}</span>
        @endif
        @if($showBio && $member->short_bio)
            <span class="team-card-bio">{{ $member->short_bio }}</span>
        @endif
        @if($showLocation && $member->location)
            <span class="team-card-meta">{{ $member->location }}</span>
        @endif
    </span>
    <span class="team-card-badge" aria-hidden="true">MM</span>
@if($asLink)
</a>
@else
</div>
@endif
