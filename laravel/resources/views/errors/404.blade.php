@extends('layouts.site')

@php
    $seo = [
        'title' => __('Page not found | MEOWMATRIX'),
        'description' => __('The page you requested does not exist.'),
        'canonical' => request()->getPathInfo(),
    ];
@endphp

@section('content')
<section class="container-page py-24 text-center">
    <p class="eyebrow mx-auto justify-center before:hidden">404</p>
    <h1 class="display mt-4">{{ __('Page not found') }}</h1>
    <p class="lede mx-auto mt-6">{{ __('That URL is not part of meowmatrix.eu. Try the homepage or services catalogue.') }}</p>
    <div class="mt-10 flex justify-center gap-3">
        <a href="{{ locale_route('home') }}" class="btn-primary">{{ __('Home') }}</a>
        <a href="{{ locale_route('services.index') }}" class="btn-ghost">{{ __('Services') }}</a>
    </div>
</section>
@endsection