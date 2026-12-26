@extends('layouts.site')

@section('content')
<article class="container-page prose max-w-3xl py-16 md:py-24 prose-headings:font-extrabold prose-headings:text-white prose-p:text-mist-200 prose-strong:text-white prose-a:text-accent">
    <h1>Cookie Policy</h1>
    <p class="text-mist-300">Last updated: December 2026</p>
    <h2>Necessary cookies</h2>
    <p>We use cookies required for security (CSRF), session continuity for the admin area, and storing your cookie preference.</p>
    <h2>Optional analytics</h2>
    <p>Analytics cookies or scripts load only after you press <strong>Accept</strong> on the consent banner. Choosing <strong>Reject</strong> keeps the site fully usable without optional tracking.</p>
    <h2>Managing preferences</h2>
    <p>Clear site cookies in your browser to see the banner again, or contact <a href="mailto:{{ config('meowmatrix.contact_email') }}">{{ config('meowmatrix.contact_email') }}</a>.</p>
</article>
@endsection
