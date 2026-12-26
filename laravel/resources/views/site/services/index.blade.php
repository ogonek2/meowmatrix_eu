@extends('layouts.site')

@section('content')
<section class="container-page py-14 md:py-20">
    @include('partials.breadcrumbs')
    <p class="eyebrow">{{ __('Services') }}</p>
    <h1 class="display mt-4 max-w-4xl">{{ __('From first idea to a') }} <span class="display-accent">{{ __('live, fast website') }}</span></h1>
    <p class="lede mt-6">{{ __('E-commerce, platforms, full-stack delivery, UX, and growth support — scoped for European product teams.') }}</p>
</section>

<section class="container-page space-y-5 pb-20 md:pb-24">
    @forelse($services as $service)
        <article class="service-row">
            <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
                <div class="flex max-w-3xl gap-4">
                    <span class="service-icon-badge" aria-hidden="true">
                        @include('partials.service-icon', ['name' => $service->icon, 'class' => 'h-6 w-6'])
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-accent">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-white md:text-3xl">
                            <a class="hover:text-accent" href="{{ locale_route('services.show', $service->slug) }}">{{ $service->title }}</a>
                        </h2>
                        <p class="mt-3 text-mist-300">{{ strip_tags($service->lead ?: $service->description) }}</p>
                    </div>
                </div>
                <a href="{{ locale_route('services.show', $service->slug) }}" class="btn-ghost shrink-0">{{ __('View') }} <span aria-hidden="true">→</span></a>
            </div>
            @if($service->children->isNotEmpty())
                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach($service->children as $child)
                        <li>
                            <a class="glass flex items-center justify-between rounded-2xl px-4 py-3 text-sm text-mist-100 transition hover:bg-white/10 hover:text-white"
                               href="{{ locale_route('services.show', [$service->slug, $child->slug]) }}">
                                <span>{{ $child->title }}</span>
                                <span aria-hidden="true" class="text-accent">→</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>
    @empty
        <p class="text-mist-300">{{ __('No services published yet.') }}</p>
    @endforelse
</section>

@include('partials.callback-banner', [
    'instance' => 'services-index',
    'headline' => __('Need a service scoped?'),
    'subcopy' => __('Leave your name and phone — choose Telegram, WhatsApp or Viber for the reply.'),
])
@endsection