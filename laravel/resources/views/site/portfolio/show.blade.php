@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-20">
    <p class="eyebrow">{{ $item->category ?: 'Case study' }}</p>
    <h1 class="display mt-4 max-w-4xl">{{ $item->title }}</h1>
    @if($item->client_name)
        <p class="mt-4 font-mono text-sm text-sky-400">{{ $item->client_name }}</p>
    @endif
    <p class="lede mt-6">{{ strip_tags($item->description) }}</p>
</section>

@if($item->imageUrl())
<section class="container-page pb-10">
    <img src="{{ $item->imageUrl() }}" alt="" class="w-full rounded-2xl border border-white/10 object-cover">
</section>
@endif

<section class="container-page grid gap-10 pb-20 lg:grid-cols-[1.4fr_0.8fr]">
    <div class="prose prose-invert max-w-none text-mist-200">
        @if($item->content)
            {!! $item->content !!}
        @endif
        @if($item->challenges)
            <h2 class="text-2xl font-semibold text-white">Challenge</h2>
            <p>{{ $item->challenges }}</p>
        @endif
        @if($item->solutions)
            <h2 class="text-2xl font-semibold text-white">Solution</h2>
            <p>{{ $item->solutions }}</p>
        @endif
    </div>
    <aside class="space-y-5">
        @if(!empty($item->technologies))
            <div class="panel">
                <p class="eyebrow">Technologies</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($item->technologies as $tech)
                        <span class="rounded-md border border-white/15 px-3 py-1 font-mono text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        @endif
        @if($item->project_url)
            <a href="{{ $item->project_url }}" class="btn-ghost w-full" rel="noopener" target="_blank">Visit project</a>
        @endif
        <button type="button" class="btn-primary w-full" data-consult-open>Start a similar project</button>
    </aside>
</section>
@endsection
