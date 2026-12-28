@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-20">
    @include('partials.breadcrumbs')
    <p class="eyebrow">{{ __('Portfolio') }}</p>
    <h1 class="display mt-4">{{ __('Case studies') }}</h1>
    <p class="lede mt-6">{{ __('Real client projects plus clearly labelled demo / concept cases. Demo metrics are illustrative scenario figures only.') }}</p>
</section>
<section class="container-page grid gap-5 pb-20 md:grid-cols-2 md:pb-24">
    @forelse($items as $item)
        <a href="{{ locale_route('cases.show', $item->slug) }}" class="image-tile group aspect-[16/11]">
            @if($item->imageUrl())
                <img src="{{ $item->imageUrl() }}" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
            @else
                <div class="h-full w-full bg-mist-200"></div>
            @endif
            @if($item->is_demo)
                <span class="demo-badge demo-badge--tile">{{ $item->demoBadgeLabel() }}</span>
            @endif
            <span class="image-tile-arrow" aria-hidden="true">↗</span>
            <span class="image-tile-copy">
                <span class="block text-xl font-extrabold text-white md:text-2xl">{{ $item->title }}</span>
                <span class="mt-1 block text-sm text-white/80">{{ $item->client_name ?: $item->category }}</span>
            </span>
        </a>
    @empty
        <p class="text-mist-300">{{ __('No case studies published yet.') }}</p>
    @endforelse
</section>
@if($items->hasPages())
    <div class="container-page pb-16">{{ $items->links('vendor.pagination.zzz') }}</div>
@endif

@include('partials.callback-banner', [
    'instance' => 'cases-index',
    'headline' => __('Want results like these?'),
    'subcopy' => __('Request a callback — name, phone, and Telegram / WhatsApp / Viber.'),
])
@endsection