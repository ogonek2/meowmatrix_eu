@php
    $relatedServices = $relatedServices ?? collect();
    $relatedCases = $relatedCases ?? collect();
    $relatedPosts = $relatedPosts ?? collect();
@endphp
@if($relatedServices->isNotEmpty() || $relatedCases->isNotEmpty() || $relatedPosts->isNotEmpty())
<section class="container-page border-t-2 border-black py-14 md:py-16">
    <p class="eyebrow">{{ __('Related') }}</p>
    <h2 class="section-title mt-4">{{ __('Keep exploring') }}</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @if($relatedServices->isNotEmpty())
            <div>
                <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ __('Services') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach($relatedServices as $svc)
                        <li>
                            <a class="text-mist-100 hover:text-accent" href="{{ locale_route('services.show', explode('/', $svc->path)) }}">
                                {{ $svc->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if($relatedCases->isNotEmpty())
            <div>
                <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ __('Cases') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach($relatedCases as $case)
                        <li>
                            <a class="text-mist-100 hover:text-accent" href="{{ locale_route('cases.show', $case->slug) }}">
                                {{ $case->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if($relatedPosts->isNotEmpty())
            <div>
                <h3 class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent">{{ __('Blog') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach($relatedPosts as $post)
                        <li>
                            <a class="text-mist-100 hover:text-accent" href="{{ locale_route('blog.show', $post->slug) }}">
                                {{ $post->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
@endif