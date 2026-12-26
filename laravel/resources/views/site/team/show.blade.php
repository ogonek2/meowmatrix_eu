@extends('layouts.site')

@section('content')
<section class="container-page grid gap-10 py-16 md:grid-cols-[0.8fr_1.2fr] md:py-24">
    <div class="panel text-center">
        @if($member->photoUrl())
            <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-40 w-40 rounded-full object-cover">
        @else
            <div class="mx-auto flex h-40 w-40 items-center justify-center rounded-full bg-ink-800 font-mono text-4xl text-accent">
                {{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}
            </div>
        @endif
        <h1 class="mt-5 text-3xl font-bold text-white">{{ $member->name }}</h1>
        <p class="mt-2 font-mono text-xs uppercase tracking-wider text-accent">{{ $member->role }}</p>
        @if($member->location)
            <p class="mt-3 text-sm text-mist-300">{{ $member->location }}</p>
        @endif
    </div>
    <div>
        @if($member->short_bio)
            <p class="lede">{{ $member->short_bio }}</p>
        @endif
        <div class="prose prose-invert mt-8 max-w-none text-mist-200">
            {!! $member->bio !!}
        </div>
        @if(!empty($member->technologies))
            <div class="mt-8 flex flex-wrap gap-2">
                @foreach($member->technologies as $tech)
                    <span class="rounded-md border border-white/15 px-3 py-1 font-mono text-xs">{{ $tech }}</span>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
