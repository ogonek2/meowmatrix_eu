@extends('layouts.site')

@section('content')
<article class="container-page prose max-w-3xl py-16 md:py-24 prose-headings:font-extrabold prose-headings:text-white prose-p:text-mist-200 prose-strong:text-white prose-li:text-mist-200 prose-a:text-accent">
    <h1>Terms of Service</h1>
    <p class="text-mist-300">Last updated: December 2026</p>
    <p>By using meowmatrix.eu you agree to these terms. The site provides information about MEOWMATRIX services and ways to contact us.</p>
    <h2>No professional advice warranty</h2>
    <p>Content on this website is for general information. Project proposals, timelines and pricing are confirmed only in writing.</p>
    <h2>Acceptable use</h2>
    <p>Do not misuse forms, attempt unauthorized access, or disrupt the service. We may block abusive traffic.</p>
    <h2>Intellectual property</h2>
    <p>Site design, text and branding belong to MEOWMATRIX unless otherwise stated. Case studies remain subject to client agreements.</p>
    <h2>Liability</h2>
    <p>To the fullest extent permitted by law, we are not liable for indirect or consequential losses arising from use of this website.</p>
    <h2>Contact</h2>
    <p><a href="mailto:{{ config('meowmatrix.contact_email') }}">{{ config('meowmatrix.contact_email') }}</a></p>
</article>
@endsection
