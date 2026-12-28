@extends('layouts.site')

@section('content')
<article class="container-page prose max-w-3xl py-16 md:py-24 prose-headings:font-extrabold prose-headings:text-white prose-p:text-mist-200 prose-strong:text-white prose-a:text-accent">
    <h1>{{ __('Cookie Policy') }}</h1>
    <p class="text-mist-300">{{ __('Last updated: December 2026') }}</p>
    <h2>{{ __('legal.cookies.necessary_heading') }}</h2>
    <p>{{ __('legal.cookies.necessary_body') }}</p>
    <h2>{{ __('legal.cookies.analytics_heading') }}</h2>
    <p>{!! __('legal.cookies.analytics_body', [
        'accept' => '<strong>'.e(__('Accept')).'</strong>',
        'reject' => '<strong>'.e(__('Reject')).'</strong>',
    ]) !!}</p>
    <h2>{{ __('legal.cookies.manage_heading') }}</h2>
    <p>{!! __('legal.cookies.manage_body', ['email' => '<a href="mailto:'.e(contact_email()).'">'.e(contact_email()).'</a>']) !!}</p>
</article>
@endsection
