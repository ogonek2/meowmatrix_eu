@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-24">
    <p class="eyebrow">Portfolio</p>
    <h1 class="display mt-4">Case studies</h1>
    <p class="lede mt-6">Real projects — not invented stats. Selected work across commerce, platforms and brand experiences.</p>
</section>
<section class="container-page grid gap-5 pb-24 md:grid-cols-2">
    @forelse($items as $item)
        <a href="{{ route('cases.show', $item->slug) }}" class="panel overflow-hidden p-0">
            @if($item->imageUrl())
                <img src="{{ $item->imageUrl() }}" alt="" class="aspect-[16/10] w-full object-cover" loading="lazy">
            @endif
            <div class="p-6">
                <p class="font-mono text-xs uppercase tracking-wider text-sky-400">{{ $item->client_name ?: $item->category }}</p>
                <h2 class="mt-2 text-2xl font-semibold text-white">{{ $item->title }}</h2>
                <p class="mt-3 text-sm text-mist-300">{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 140) }}</p>
            </div>
        </a>
    @empty
        <p class="text-mist-300">No case studies published yet.</p>
    @endforelse
</section>
<div class="container-page pb-20">{{ $items->links() }}</div>
@endsection
