@extends('layouts.site')

@section('content')
<section class="container-page grid gap-10 py-14 md:grid-cols-[0.8fr_1.2fr] md:py-20">
    <div class="panel text-center">
        @if($member->photoUrl())
            <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-40 w-40 rounded-full object-cover">
        @else
            <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-full bg-mist-100 text-4xl font-extrabold text-accent">
                {{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}
            </div>
        @endif
        <h1 class="mt-5 text-3xl font-extrabold text-ink-950">{{ $member->name }}</h1>
        <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-accent">{{ $member->role }}</p>
        @if($member->location)
            <p class="mt-3 text-sm text-mist-300">{{ $member->location }}</p>
        @endif
    </div>
    <div>
        @if($member->short_bio)
            <p class="lede">{{ $member->short_bio }}</p>
        @endif
        <div class="prose-site mt-8 max-w-none">
            {!! $member->bio !!}
        </div>
        @if(!empty($member->technologies))
            <div class="mt-8 flex flex-wrap gap-2">
                @foreach($member->technologies as $tech)
                    <span class="rounded-full border border-ink-950/10 bg-mist-100 px-3 py-1 text-xs font-medium">{{ $tech }}</span>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
