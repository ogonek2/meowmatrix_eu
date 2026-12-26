@extends('layouts.site')

@section('content')
<section class="team-roster py-14 md:py-20">
    <div class="team-roster-bg" aria-hidden="true"></div>
    <div class="container-page team-profile-layout pb-10 md:pb-16">
        @include('partials.team-card', [
            'member' => $member,
            'variant' => 'hero',
            'asLink' => false,
            'showLocation' => true,
        ])

        <div class="team-profile-copy">
            @if($member->short_bio)
                <p class="lede">{{ $member->short_bio }}</p>
            @endif
            <div class="prose-site mt-6 max-w-none">
                {!! $member->bio !!}
            </div>
            @if(!empty($member->technologies))
                <div class="team-tech">
                    @foreach($member->technologies as $tech)
                        <span>{{ $tech }}</span>
                    @endforeach
                </div>
            @endif
            <div class="mt-8">
                <a href="{{ route('team.index') }}" class="btn-ghost">All teammates</a>
            </div>
        </div>
    </div>
</section>
@endsection
