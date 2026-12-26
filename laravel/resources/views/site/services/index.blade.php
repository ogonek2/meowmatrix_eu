@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-24">
    <p class="eyebrow">Services</p>
    <h1 class="display mt-4 max-w-4xl">From first idea to a live, fast website</h1>
    <p class="lede mt-6">E-commerce, platforms, full-stack delivery, UX, and growth support — scoped for European product teams.</p>
</section>

<section class="container-page pb-24 space-y-10">
    @forelse($services as $service)
        <article class="panel">
            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-semibold text-white md:text-3xl">
                        <a class="hover:text-sky-400" href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a>
                    </h2>
                    <p class="mt-3 text-mist-300">{{ strip_tags($service->lead ?: $service->description) }}</p>
                </div>
                <a href="{{ route('services.show', $service->slug) }}" class="btn-ghost shrink-0">View</a>
            </div>
            @if($service->children->isNotEmpty())
                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach($service->children as $child)
                        <li>
                            <a class="block rounded-lg border border-white/10 px-4 py-3 text-sm text-mist-200 transition hover:border-sky-400/40 hover:text-white"
                               href="{{ route('services.show', [$service->slug, $child->slug]) }}">
                                {{ $child->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </article>
    @empty
        <p class="text-mist-300">No services published yet.</p>
    @endforelse
</section>
@endsection
