@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-24">
    <p class="eyebrow">Team</p>
    <h1 class="display mt-4">People behind the work</h1>
    <p class="lede mt-6">A compact, senior team with product taste — designers and engineers who ship together.</p>
</section>
<section class="container-page grid gap-5 pb-24 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($items as $member)
        <article class="panel text-center transition hover:-translate-y-1 hover:border-accent/40">
            @if($member->photoUrl())
                <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-28 w-28 rounded-full object-cover" loading="lazy">
            @else
                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-ink-800 font-mono text-2xl text-accent">
                    {{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}
                </div>
            @endif
            <h2 class="mt-4 text-xl font-bold text-white">
                @if($member->show_on_detail_page)
                    <a href="{{ route('team.show', $member->slug) }}" class="hover:text-accent">{{ $member->name }}</a>
                @else
                    {{ $member->name }}
                @endif
            </h2>
            <p class="mt-1 font-mono text-xs uppercase tracking-wider text-accent">{{ $member->role }}</p>
            @if($member->short_bio)
                <p class="mt-3 text-sm text-mist-300">{{ $member->short_bio }}</p>
            @endif
            @if($member->location)
                <p class="mt-3 font-mono text-xs text-mist-300">{{ $member->location }}</p>
            @endif
        </article>
    @empty
        <p class="text-mist-300">Team profiles will appear after seeding.</p>
    @endforelse
</section>
@endsection
