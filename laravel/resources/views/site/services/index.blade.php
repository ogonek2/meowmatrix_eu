@extends('layouts.site')

@php
    $tones = ['tone-orange', 'tone-yellow', 'tone-lime', 'tone-teal', 'tone-lavender'];
@endphp

@section('content')
<section class="container-page py-16 md:py-24">
    <p class="eyebrow">Services</p>
    <h1 class="display mt-4 max-w-4xl">From first idea to a live, fast website</h1>
    <p class="lede mt-6">E-commerce, platforms, full-stack delivery, UX, and growth support — scoped for European product teams.</p>
</section>

<section class="container-page pb-24">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($services as $service)
            @php $tone = $tones[$loop->index % count($tones)]; @endphp
            <article class="flex flex-col gap-4">
                <a href="{{ route('services.show', $service->slug) }}" class="service-tile {{ $tone }}">
                    <div>
                        <p class="service-tile-index">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</p>
                        <h2 class="service-tile-title">{{ $service->title }}</h2>
                        <p class="mt-4 max-w-[32ch] text-sm leading-relaxed text-ink-950/75">
                            {{ \Illuminate\Support\Str::limit(strip_tags($service->lead ?: $service->description), 110) }}
                        </p>
                    </div>
                    <div class="service-tile-tags">
                        @if($service->children->isNotEmpty())
                            @foreach($service->children->take(4) as $child)
                                <span>#{{ \Illuminate\Support\Str::slug(\Illuminate\Support\Str::limit($child->title, 16, ''), '') }}</span>
                            @endforeach
                        @else
                            <span>#delivery</span>
                        @endif
                    </div>
                    <span class="service-tile-icon">
                        @include('partials.service-icon', ['name' => $service->icon, 'class' => 'h-full w-full'])
                    </span>
                </a>
                @if($service->children->isNotEmpty())
                    <ul class="grid gap-2">
                        @foreach($service->children as $child)
                            <li>
                                <a class="flex items-center justify-between rounded-xl border border-white/10 bg-ink-900/60 px-4 py-3 text-sm text-mist-200 transition hover:border-accent/40 hover:text-white"
                                   href="{{ route('services.show', [$service->slug, $child->slug]) }}">
                                    <span>{{ $child->title }}</span>
                                    <span aria-hidden="true" class="text-accent">→</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </article>
        @empty
            <p class="text-mist-300">No services published yet.</p>
        @endforelse
    </div>
</section>
@endsection
