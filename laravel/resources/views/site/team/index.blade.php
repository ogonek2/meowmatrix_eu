@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-20">
    <p class="eyebrow">Team</p>
    <h1 class="display mt-4">People behind the work</h1>
    <p class="lede mt-6">A compact, senior team with product taste — designers and engineers who ship together.</p>
</section>
<section class="container-page grid gap-5 pb-20 sm:grid-cols-2 lg:grid-cols-3 md:pb-24">
    @forelse($items as $member)
        <article class="panel text-center">
            @if($member->photoUrl())
                <img src="{{ $member->photoUrl() }}" alt="" class="mx-auto h-28 w-28 rounded-full object-cover" loading="lazy">
            @else
                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-mist-100 text-2xl font-extrabold text-accent">
                    {{ \Illuminate\Support\Str::substr($member->name, 0, 1) }}
                </div>
            @endif
            <h2 class="mt-4 text-xl font-extrabold text-ink-950">
                @if($member->show_on_detail_page)
                    <a href="{{ route('team.show', $member->slug) }}" class="hover:text-accent">{{ $member->name }}</a>
                @else
                    {{ $member->name }}
                @endif
            </h2>
            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $member->role }}</p>
            @if($member->short_bio)
                <p class="mt-3 text-sm text-mist-300">{{ $member->short_bio }}</p>
            @endif
            @if($member->location)
                <p class="mt-3 text-xs text-mist-300">{{ $member->location }}</p>
            @endif
        </article>
    @empty
        <p class="text-mist-300">Team profiles will appear after seeding.</p>
    @endforelse
</section>
@endsection
