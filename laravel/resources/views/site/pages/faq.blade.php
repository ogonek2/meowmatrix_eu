@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-20">
    @include('partials.breadcrumbs')
    <p class="eyebrow">{{ __('FAQ') }}</p>
    <h1 class="display mt-4">{{ __('Frequently asked questions') }}</h1>
</section>
<section class="container-page space-y-3 pb-20 md:pb-24">
    @forelse($faqs as $faq)
        <details class="panel">
            <summary class="cursor-pointer text-lg font-semibold text-white">{{ $faq->question }}</summary>
            <div class="prose-site mt-3 max-w-none text-mist-300">{!! $faq->answer !!}</div>
        </details>
    @empty
        <p class="text-mist-300">{{ __('FAQ entries will appear after seeding.') }}</p>
    @endforelse
</section>

@push('head')
@if($faqs->isNotEmpty())
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@'.'type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($f) => [
        '@'.'type' => 'Question',
        'name' => $f->question,
        'acceptedAnswer' => [
            '@'.'type' => 'Answer',
            'text' => trim(strip_tags($f->answer)),
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endif
@endpush
@endsection