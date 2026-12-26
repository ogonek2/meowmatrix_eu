@extends('layouts.site')

@section('content')
<article class="container-page prose max-w-3xl py-16 md:py-24 prose-headings:font-extrabold prose-headings:text-white prose-p:text-mist-200 prose-strong:text-white prose-li:text-mist-200 prose-a:text-accent">
    <h1>Privacy Policy</h1>
    <p class="text-mist-300">Last updated: December 2026</p>
    <p>MEOWMATRIX (“we”, “us”) operates meowmatrix.eu. This policy explains how we process personal data when you use our website or contact us.</p>
    <h2>Controller</h2>
    <p>Contact: <a href="mailto:{{ contact_email() }}">{{ contact_email() }}</a>. Public contact is this email or the on-site feedback form only.</p>
    <h2>What we collect</h2>
    <ul>
        <li>Contact and brief form data you submit (name, email, phone, company, message, project details).</li>
        <li>Technical data needed to secure the site (IP address, user agent) when forms are submitted.</li>
        <li>Cookie preference choice (accept/reject).</li>
        <li>Optional analytics data only after you accept cookies.</li>
    </ul>
    <h2>Purposes and legal bases</h2>
    <ul>
        <li>Responding to enquiries and preparing proposals — legitimate interests / steps prior to a contract.</li>
        <li>Storing consent records — legal obligation / accountability under GDPR.</li>
        <li>Optional marketing emails — consent (can be withdrawn).</li>
        <li>Security and abuse prevention — legitimate interests.</li>
    </ul>
    <h2>Recipients</h2>
    <p>Hosting provider (ukraine.com.ua), optional internal staff notification tooling for form alerts, and transactional email if configured. We do not sell personal data.</p>
    <h2>International transfers</h2>
    <p>Our team and hosting may process data in Ukraine. Where required, we rely on appropriate safeguards and contractual measures.</p>
    <h2>Retention</h2>
    <p>Enquiry and brief records are kept while needed to handle your request and for a limited follow-up period, unless a longer retention is required by law or an active project.</p>
    <h2>Your rights</h2>
    <p>You may request access, rectification, erasure, restriction, portability, and objection, and you may lodge a complaint with a supervisory authority. Contact us at the email above.</p>
</article>
@endsection
