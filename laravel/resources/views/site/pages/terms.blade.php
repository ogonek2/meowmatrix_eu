@extends('layouts.site')

@section('content')
<article class="container-page prose max-w-3xl py-16 md:py-24 prose-headings:font-extrabold prose-headings:text-white prose-p:text-mist-200 prose-strong:text-white prose-li:text-mist-200 prose-a:text-accent">
    <h1>{{ __('Terms of Service') }}</h1>
    <p class="text-mist-300">{{ __('Last updated: December 2026') }}</p>
    <p>{{ __('legal.terms.intro') }}</p>
    <h2>{{ __('legal.terms.advice_heading') }}</h2>
    <p>{{ __('legal.terms.advice_body') }}</p>
    <h2>{{ __('legal.terms.use_heading') }}</h2>
    <p>{{ __('legal.terms.use_body') }}</p>
    <h2>{{ __('legal.terms.ip_heading') }}</h2>
    <p>{{ __('legal.terms.ip_body') }}</p>
    <h2>{{ __('legal.terms.liability_heading') }}</h2>
    <p>{{ __('legal.terms.liability_body') }}</p>
    <h2>{{ __('legal.terms.contact_heading') }}</h2>
    <p><a href="mailto:{{ contact_email() }}">{{ contact_email() }}</a></p>
</article>
@endsection
