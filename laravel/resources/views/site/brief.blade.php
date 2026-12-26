@extends('layouts.site')

@section('content')
<section class="container-page py-16 md:py-20">
    <p class="eyebrow">Intake</p>
    <h1 class="display mt-4">Project brief</h1>
    <p class="lede mt-6">Seven focused fields are enough to start a technical specification. Submissions are saved in our EU database even if notifications fail.</p>
</section>

<section class="container-page pb-24">
    <form action="{{ route('brief.store') }}" method="post" data-ajax-form class="panel mx-auto max-w-3xl space-y-4">
        @csrf
        <input type="hidden" name="page_url" value="{{ url()->current() }}">
        <div class="hidden" aria-hidden="true">
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
            <input type="text" name="fax_number" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="admin-label text-mist-300" for="b-name">Your name *</label>
                <input id="b-name" name="name" required class="admin-input bg-ink-800 text-white border-white/10">
            </div>
            <div>
                <label class="admin-label text-mist-300" for="b-email">Email *</label>
                <input id="b-email" type="email" name="email" required class="admin-input bg-ink-800 text-white border-white/10">
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="admin-label text-mist-300" for="b-phone">Phone</label>
                <input id="b-phone" name="phone" class="admin-input bg-ink-800 text-white border-white/10">
            </div>
            <div>
                <label class="admin-label text-mist-300" for="b-company">Company</label>
                <input id="b-company" name="company" class="admin-input bg-ink-800 text-white border-white/10">
            </div>
        </div>
        <div>
            <label class="admin-label text-mist-300" for="b-project">Project name</label>
            <input id="b-project" name="project_name" class="admin-input bg-ink-800 text-white border-white/10">
        </div>
        <div>
            <label class="admin-label text-mist-300" for="b-type">Project type</label>
            <select id="b-type" name="project_type" class="admin-input bg-ink-800 text-white border-white/10">
                <option value="">Select…</option>
                <option>E-commerce</option>
                <option>Web platform / SaaS</option>
                <option>Corporate website</option>
                <option>Redesign / migration</option>
                <option>Other</option>
            </select>
        </div>
        <div>
            <label class="admin-label text-mist-300" for="b-audience">Target audience</label>
            <textarea id="b-audience" name="audience" rows="2" class="admin-input bg-ink-800 text-white border-white/10"></textarea>
        </div>
        <div>
            <label class="admin-label text-mist-300" for="b-features">Features & scope</label>
            <textarea id="b-features" name="features" rows="4" class="admin-input bg-ink-800 text-white border-white/10"></textarea>
        </div>
        <div>
            <label class="admin-label text-mist-300" for="b-design">Design & content notes</label>
            <textarea id="b-design" name="design_notes" rows="3" class="admin-input bg-ink-800 text-white border-white/10"></textarea>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="admin-label text-mist-300" for="b-budget">Budget</label>
                <select id="b-budget" name="budget" class="admin-input bg-ink-800 text-white border-white/10">
                    <option value="">Not sure yet</option>
                    <option>€10k–25k</option>
                    <option>€25k–50k</option>
                    <option>€50k–100k</option>
                    <option>€100k+</option>
                </select>
            </div>
            <div>
                <label class="admin-label text-mist-300" for="b-timeline">Timeline</label>
                <input id="b-timeline" name="timeline" class="admin-input bg-ink-800 text-white border-white/10" placeholder="e.g. Q2 launch">
            </div>
        </div>
        <div>
            <label class="admin-label text-mist-300" for="b-message">Anything else</label>
            <textarea id="b-message" name="message" rows="3" class="admin-input bg-ink-800 text-white border-white/10"></textarea>
        </div>
        <label class="flex items-start gap-2 text-sm text-mist-300">
            <input type="checkbox" name="consent_privacy" value="1" required class="mt-1">
            <span>I agree to the <a href="{{ route('privacy') }}" class="text-sky-400 underline">privacy policy</a>. *</span>
        </label>
        <label class="flex items-start gap-2 text-sm text-mist-300">
            <input type="checkbox" name="consent_marketing" value="1" class="mt-1">
            <span>Optional marketing emails.</span>
        </label>
        <p class="text-sm" data-form-status></p>
        <button type="submit" class="btn-primary">Submit brief</button>
    </form>
</section>
@endsection
