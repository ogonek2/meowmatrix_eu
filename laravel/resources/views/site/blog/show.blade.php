@extends('layouts.site')

@section('content')
<article>
    <section class="container-page py-14 md:py-18">
        @include('partials.breadcrumbs')
        <p class="eyebrow">
            {{ $post->category?->name ?? __('Article') }}
            @if($post->published_at)
                · {{ $post->published_at->format('d M Y') }}
            @endif
        </p>
        <h1 class="display mt-4 max-w-4xl">{{ $post->title }}</h1>
        @if($post->excerpt)
            <p class="lede mt-6">{{ strip_tags($post->excerpt) }}</p>
        @endif
        @if($post->author)
            <p class="mt-4 font-mono text-[11px] uppercase tracking-[0.14em] text-mist-300">{{ __('By :author', ['author' => $post->author]) }}</p>
        @endif
    </section>

    @if($post->imageUrl())
        <section class="container-page pb-10">
            <img src="{{ $post->imageUrl() }}" alt="" class="w-full object-cover" style="border:2px solid #000; box-shadow:6px 6px 0 0 #000">
        </section>
    @endif

    <section class="container-page grid gap-10 pb-12 lg:grid-cols-[1.5fr_0.7fr]">
        <div class="prose-site max-w-none">
            {!! $post->content !!}
        </div>
        <aside class="space-y-5">
            @if($post->tags->isNotEmpty())
                <div class="panel-muted">
                    <p class="eyebrow">{{ __('Tags') }}</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($post->tags as $tag)
                            <span class="border-2 border-black bg-ink-900 px-3 py-1 text-xs font-medium text-mist-100">{{ $tag->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="panel">
                <p class="eyebrow">{{ __('Next step') }}</p>
                <p class="mt-3 text-sm text-mist-300">{{ __('Need this applied to your European product?') }}</p>
                <button type="button" class="btn-primary mt-4 w-full" data-consult-open>{{ __('Contact us') }}</button>
                <a href="{{ locale_route('services.index') }}" class="btn-ghost mt-3 w-full">{{ __('View services') }}</a>
            </div>
        </aside>
    </section>
</article>

@include('partials.faq-section', ['faqs' => $faqs, 'faqHeading' => 'Questions before you start'])
@include('partials.related-content', [
    'relatedServices' => $relatedServices,
    'relatedCases' => $relatedCases,
    'relatedPosts' => $relatedPosts,
])

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@'.'type' => 'BlogPosting',
    'headline' => $post->title,
    'description' => strip_tags((string) ($post->excerpt ?: $post->meta_description)),
    'datePublished' => optional($post->published_at)->toAtomString(),
    'dateModified' => optional($post->updated_at)->toAtomString(),
    'author' => [
        '@'.'type' => 'Organization',
        'name' => $post->author ?: 'MEOWMATRIX',
    ],
    'publisher' => [
        '@'.'type' => 'Organization',
        'name' => 'MEOWMATRIX',
        'logo' => [
            '@'.'type' => 'ImageObject',
            'url' => site_url('/images/badger-logo.png'),
        ],
    ],
    'image' => $post->ogImageUrl() ?: site_url('/images/og-default.png'),
    'mainEntityOfPage' => site_url('/blog/'.$post->slug),
    'url' => site_url('/blog/'.$post->slug),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endpush
@endsection