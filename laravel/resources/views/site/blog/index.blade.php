@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-20">
    @include('partials.breadcrumbs')
    <p class="eyebrow">{{ __('Insights') }}</p>
    <h1 class="display mt-4 max-w-4xl">{{ __('Blog for European product teams') }}</h1>
    <p class="lede mt-6">
        {{ __('UX, conversion, technical SEO and architecture notes from shipping real products across the EU market.') }}
    </p>

    @if($categories->isNotEmpty())
        <div class="mt-8 flex flex-wrap gap-2">
            <a href="{{ locale_route('blog.index') }}" class="nav-link {{ empty($activeCategory) ? 'nav-link-active' : '' }}">{{ __('All') }}</a>
            @foreach($categories as $cat)
                <a href="{{ locale_route('blog.index', ['category' => $cat->slug]) }}" class="nav-link {{ $activeCategory === $cat->slug ? 'nav-link-active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    @endif
</section>

<section class="container-page grid gap-5 pb-20 md:grid-cols-2 lg:grid-cols-3">
    @forelse($posts as $post)
        <a href="{{ locale_route('blog.show', $post->slug) }}" class="panel group block transition hover:shadow-[8px_8px_0_0_var(--color-accent)]">
            @if($post->imageUrl())
                <img src="{{ $post->imageUrl() }}" alt="" class="mb-4 aspect-[16/10] w-full object-cover" loading="lazy" style="border:2px solid #000">
            @endif
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">
                {{ $post->category?->name ?? __('Article') }}
                @if($post->published_at)
                    · {{ $post->published_at->format('d M Y') }}
                @endif
            </p>
            <h2 class="mt-2 text-xl font-bold text-white group-hover:text-accent">{{ $post->title }}</h2>
            <p class="mt-2 text-sm text-mist-300">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 140) }}</p>
        </a>
    @empty
        <p class="text-mist-300 md:col-span-3">{{ __('Articles will appear here after the additive import.') }}</p>
    @endforelse
</section>

@if($posts->hasPages())
    <div class="container-page pb-16">
        {{ $posts->links('vendor.pagination.zzz') }}
    </div>
@endif

@include('partials.callback-banner', [
    'instance' => 'blog-index',
    'headline' => __('Discuss an idea from the blog'),
    'subcopy' => __('Leave a callback request with your preferred messenger.'),
])
@endsection