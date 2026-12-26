@php
    $faqs = $faqs ?? collect();
    $faqHeading = $faqHeading ?? __('Frequently asked questions');
@endphp
@if($faqs->isNotEmpty())
<section class="container-page py-14 md:py-16" id="faq">
    <p class="eyebrow">{{ __('FAQ') }}</p>
    <h2 class="section-title mt-4">{{ __($faqHeading) }}</h2>
    <div class="mt-8 space-y-3">
        @foreach($faqs as $faq)
            <details class="panel">
                <summary class="cursor-pointer text-lg font-semibold text-white">{{ $faq->question }}</summary>
                <div class="prose-site mt-3 max-w-none">{!! $faq->answer !!}</div>
            </details>
        @endforeach
    </div>
</section>

@push('head')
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
@endpush
@endif
