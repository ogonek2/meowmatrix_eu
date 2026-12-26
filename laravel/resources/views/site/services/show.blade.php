@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-20">
    <nav class="mb-6 font-mono text-xs text-mist-300" aria-label="Breadcrumb">
        <a href="{{ route('services.index') }}" class="hover:text-accent">Services</a>
        @if($service->parent_id)
            <span> / </span>
            <a href="{{ route('services.show', $parent->slug) }}" class="hover:text-accent">{{ $parent->title }}</a>
        @endif
        <span> / </span>
        <span class="text-white">{{ $service->title }}</span>
    </nav>
    <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-card-yellow text-ink-950">
        @include('partials.service-icon', ['name' => $service->icon, 'class' => 'h-8 w-8'])
    </div>
    <h1 class="display mt-2 max-w-4xl">{{ $service->title }}</h1>
    @if($service->lead)
        <p class="lede mt-6">{{ strip_tags($service->lead) }}</p>
    @endif
    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
        <button type="button" class="btn-primary" data-consult-open>Discuss this service</button>
        <a href="{{ route('brief') }}" class="btn-ghost">Start a brief</a>
    </div>
</section>

<section class="container-page grid gap-10 pb-20 lg:grid-cols-[1.4fr_0.8fr]">
    <div class="prose prose-invert max-w-none text-mist-200">
        @if($service->description)
            <p>{{ strip_tags($service->description) }}</p>
        @endif
        @if($service->content)
            {!! $service->content !!}
        @endif

        @if(!empty($service->benefits))
            <h2 class="mt-10 text-2xl font-bold text-white">What you get</h2>
            <ul class="mt-4 space-y-2">
                @foreach($service->benefits as $b)
                    <li>{{ is_array($b) ? ($b['text'] ?? json_encode($b)) : $b }}</li>
                @endforeach
            </ul>
        @endif

        @if(!empty($service->process_steps))
            <h2 class="mt-10 text-2xl font-bold text-white">How we deliver</h2>
            <ol class="mt-4 space-y-3">
                @foreach($service->process_steps as $step)
                    <li class="panel">
                        <p class="font-semibold text-white">{{ is_array($step) ? ($step['title'] ?? $step['step'] ?? 'Step') : $step }}</p>
                        @if(is_array($step) && !empty($step['text'] ?? $step['description'] ?? null))
                            <p class="mt-1 text-sm text-mist-300">{{ $step['text'] ?? $step['description'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    <aside class="space-y-5">
        @if(!empty($service->technologies))
            <div class="panel">
                <p class="eyebrow">Stack</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($service->technologies as $tech)
                        <span class="rounded-md border border-white/15 px-3 py-1 font-mono text-xs">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        @if($service->relationLoaded('children') && $service->children->isNotEmpty())
            <div class="panel">
                <p class="eyebrow">Related</p>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach($service->children as $child)
                        <li><a class="text-mist-200 hover:text-accent" href="{{ route('services.show', [$service->slug, $child->slug]) }}">{{ $child->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($faqs->isNotEmpty())
            <div class="panel">
                <p class="eyebrow">FAQ</p>
                <div class="mt-4 space-y-3">
                    @foreach($faqs as $faq)
                        <details>
                            <summary class="cursor-pointer text-sm font-medium text-white">{{ $faq->question }}</summary>
                            <div class="mt-2 text-sm text-mist-300">{!! $faq->answer !!}</div>
                        </details>
                    @endforeach
                </div>
            </div>
        @endif
    </aside>
</section>

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@'.'type' => 'Service',
    'name' => $service->title,
    'description' => strip_tags((string) ($service->lead ?: $service->description)),
    'provider' => [
        '@'.'type' => 'Organization',
        'name' => 'MEOWMATRIX',
        'url' => site_url('/'),
    ],
    'url' => site_url('/services/'.$service->path),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endpush
@endsection
