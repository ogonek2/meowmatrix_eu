@extends('layouts.site')

@section('content')
<article class="container-page prose max-w-3xl py-16 md:py-24 prose-headings:font-extrabold prose-headings:text-white prose-p:text-mist-200 prose-strong:text-white prose-li:text-mist-200 prose-a:text-accent">
    <h1>{{ __('Privacy Policy') }}</h1>
    <p class="text-mist-300">{{ __('Last updated: December 2026') }}</p>
    <p>{{ __('legal.privacy.intro') }}</p>
    <h2>{{ __('legal.privacy.controller_heading') }}</h2>
    <p>{!! __('legal.privacy.controller_body', ['email' => '<a href="mailto:'.e(contact_email()).'">'.e(contact_email()).'</a>']) !!}</p>
    <h2>{{ __('legal.privacy.collect_heading') }}</h2>
    <ul>
        @foreach(__('legal.privacy.collect') as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
    <h2>{{ __('legal.privacy.purposes_heading') }}</h2>
    <ul>
        @foreach(__('legal.privacy.purposes') as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>
    <h2>{{ __('legal.privacy.recipients_heading') }}</h2>
    <p>{{ __('legal.privacy.recipients_body') }}</p>
    <h2>{{ __('legal.privacy.transfers_heading') }}</h2>
    <p>{{ __('legal.privacy.transfers_body') }}</p>
    <h2>{{ __('legal.privacy.retention_heading') }}</h2>
    <p>{{ __('legal.privacy.retention_body') }}</p>
    <h2>{{ __('legal.privacy.rights_heading') }}</h2>
    <p>{{ __('legal.privacy.rights_body') }}</p>
</article>
@endsection
