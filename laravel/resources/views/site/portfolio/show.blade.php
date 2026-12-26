@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-18">
    @include('partials.breadcrumbs')
    <p class="eyebrow">{{ $item->category ? __($item->category) : __('Case study') }}</p>
    @if($item->is_demo)
        <p class="demo-badge demo-badge--page mt-4">{{ $item->demoBadgeLabel() }}</p>
    @endif
    <h1 class="display mt-4 max-w-4xl">{{ $item->title }}</h1>
    @if($item->client_name)
        <p class="mt-4 text-sm font-semibold text-accent">{{ $item->client_name }}</p>
    @endif
    <p class="lede mt-6">{{ strip_tags($item->description) }}</p>
    @if($item->is_demo)
        <p class="demo-disclaimer mt-4">{{ $item->demoDisclaimerText() }}</p>
    @endif
</section>

@if($item->imageUrl())
<section class="container-page pb-10">
    <img src="{{ $item->imageUrl() }}" alt="" class="w-full object-cover" style="border:2px solid #000; box-shadow:6px 6px 0 0 #000">
</section>
@endif

<section class="container-page grid gap-10 pb-12 lg:grid-cols-[1.4fr_0.8fr]">
    <div class="prose-site max-w-none">
        @if($item->content)
            {!! $item->content !!}
        @endif
        @if($item->challenges)
            <h2 class="text-2xl">{{ __('Challenge') }}</h2>
            <p>{{ $item->challenges }}</p>
        @endif
        @if($item->solutions)
            <h2 class="text-2xl">{{ __('Solution') }}</h2>
            <p>{{ $item->solutions }}</p>
        @endif
    </div>
    <aside class="space-y-5">
        @if(!empty($item->technologies))
            <div class="panel-muted">
                <p class="eyebrow">{{ __('Technologies') }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($item->technologies as $tech)
                        <span class="border-2 border-black bg-ink-900 px-3 py-1 text-xs font-medium text-mist-100">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        @endif
        @if($item->project_url)
            <a href="{{ $item->project_url }}" class="btn-ghost w-full" rel="noopener" target="_blank">{{ __('Visit project') }}</a>
        @endif
        <button type="button" class="btn-primary w-full" data-consult-open>{{ __('Start a similar project') }}</button>
    </aside>
</section>

@include('partials.faq-section', ['faqs' => $faqs, 'faqHeading' => 'Before a similar project'])
@include('partials.related-content', [
    'relatedServices' => $relatedServices,
    'relatedCases' => $related,
    'relatedPosts' => $relatedPosts,
])
@endsection