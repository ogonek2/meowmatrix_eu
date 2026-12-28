@extends('layouts.site')

@section('content')
<section class="team-roster py-14 md:py-20" aria-labelledby="team-page-title">
    <div class="team-roster-bg" aria-hidden="true"></div>
    <div class="container-page">
        <p class="eyebrow">{{ __('Team') }}</p>
        <h1 id="team-page-title" class="display mt-4">{{ __('People behind the work') }}</h1>
        <p class="lede mt-6">{{ __('A compact, senior team with product taste — designers and engineers who ship together.') }}</p>

        <div class="team-rail team-rail--page mt-10 pb-6 md:pb-10">
            @forelse($items as $member)
                @include('partials.team-card', [
                    'member' => $member,
                    'showBio' => true,
                    'showLocation' => true,
                    'linkFallback' => locale_route('team.index'),
                ])
            @empty
                <p class="text-mist-300">{{ __('Team profiles will appear after seeding.') }}</p>
            @endforelse
        </div>
    </div>
</section>

@include('partials.callback-banner', [
    'instance' => 'team-index',
    'headline' => __('Talk to the team'),
    'subcopy' => __('Name, phone, and Telegram / WhatsApp / Viber — we will get back to you.'),
])
@endsection