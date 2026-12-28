@extends('layouts.site')

@section('content')
<section class="brief-page" data-brief-wizard data-brief-progress-format="{{ __('Step :current of :total — :title') }}">
    <div class="container-page brief-page-inner">
        <header class="brief-intro">
            <p class="brief-kicker">{{ __('Project intake') }}</p>
            <h1 class="brief-title">{{ __('Project brief') }}</h1>
            <p class="brief-lede">
                {{ __('Answer a few short steps — we use this to prepare a clear technical specification. You can go back anytime; your answers stay filled in.') }}
            </p>
        </header>

        <div class="brief-progress" data-brief-progress aria-label="{{ __('Form progress') }}">
            <ol class="brief-progress-list">
                <li class="brief-progress-item is-current" data-brief-step-indicator="0">
                    <span class="brief-progress-num">1</span>
                    <span class="brief-progress-label">{{ __('Contact') }}</span>
                </li>
                <li class="brief-progress-item" data-brief-step-indicator="1">
                    <span class="brief-progress-num">2</span>
                    <span class="brief-progress-label">{{ __('Project') }}</span>
                </li>
                <li class="brief-progress-item" data-brief-step-indicator="2">
                    <span class="brief-progress-num">3</span>
                    <span class="brief-progress-label">{{ __('Scope') }}</span>
                </li>
                <li class="brief-progress-item" data-brief-step-indicator="3">
                    <span class="brief-progress-num">4</span>
                    <span class="brief-progress-label">{{ __('Plan') }}</span>
                </li>
                <li class="brief-progress-item" data-brief-step-indicator="4">
                    <span class="brief-progress-num">5</span>
                    <span class="brief-progress-label">{{ __('Send') }}</span>
                </li>
            </ol>
            <p class="brief-progress-meta" data-brief-progress-text>{{ __('Step :current of :total — :title', ['current' => 1, 'total' => 5, 'title' => __('About you')]) }}</p>
        </div>

        <form
            action="{{ route('brief.store') }}"
            method="post"
            data-ajax-form
            data-brief-form
            class="brief-form"
            novalidate
        >
            @csrf
            <input type="hidden" name="page_url" value="{{ url()->current() }}">
            <div class="hidden" aria-hidden="true">
                <label>Website URL<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label>
                <label>Fax<input type="text" name="fax_number" tabindex="-1" autocomplete="off"></label>
            </div>

            {{-- Step 1: Contact --}}
            <fieldset class="brief-step is-active" data-brief-step="0" data-brief-step-title="{{ __('About you') }}">
                <legend class="brief-step-title">{{ __('About you') }}</legend>
                <p class="brief-step-hint">{{ __('So we know who to reply to. Name and email are required.') }}</p>

                <div class="brief-field">
                    <label class="brief-label" for="b-name">{{ __('Your name') }} <span class="brief-req">*</span></label>
                    <p class="brief-help">{{ __('How should we address you in our reply?') }}</p>
                    <input id="b-name" name="name" required autocomplete="name" class="brief-input" placeholder="{{ __('e.g. Alex Müller') }}">
                    <p class="brief-error" data-error-for="name" hidden></p>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="b-email">{{ __('Work email') }} <span class="brief-req">*</span></label>
                    <p class="brief-help">{{ __('We send the follow-up here — use an address you check often.') }}</p>
                    <input id="b-email" type="email" name="email" required autocomplete="email" inputmode="email" class="brief-input" placeholder="{{ __('you@company.com') }}">
                    <p class="brief-error" data-error-for="email" hidden></p>
                </div>

                <div class="brief-grid">
                    <div class="brief-field">
                        <label class="brief-label" for="b-phone">{{ __('Phone') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                        <p class="brief-help">{{ __('Include country code if you prefer a call.') }}</p>
                        <input id="b-phone" name="phone" autocomplete="tel" class="brief-input" placeholder="+49 …">
                        <p class="brief-error" data-error-for="phone" hidden></p>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="b-company">{{ __('Company') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                        <p class="brief-help">{{ __('Brand or organisation name is enough.') }}</p>
                        <input id="b-company" name="company" autocomplete="organization" class="brief-input" placeholder="{{ __('Company name') }}">
                        <p class="brief-error" data-error-for="company" hidden></p>
                    </div>
                </div>
            </fieldset>

            {{-- Step 2: Project --}}
            <fieldset class="brief-step" data-brief-step="1" data-brief-step-title="{{ __('Your project') }}" hidden>
                <legend class="brief-step-title">{{ __('Your project') }}</legend>
                <p class="brief-step-hint">{{ __('A short overview helps us understand the product before we dig into scope.') }}</p>

                <div class="brief-field">
                    <label class="brief-label" for="b-project">{{ __('Project name') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                    <p class="brief-help">{{ __('Working title is fine — e.g. “Customer portal” or “Shop redesign”.') }}</p>
                    <input id="b-project" name="project_name" class="brief-input" placeholder="{{ __('Working title') }}">
                    <p class="brief-error" data-error-for="project_name" hidden></p>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="b-type">{{ __('Project type') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                    <p class="brief-help">{{ __('Pick the closest match — we can refine later.') }}</p>
                    <select id="b-type" name="project_type" class="brief-input">
                        <option value="">{{ __('Select…') }}</option>
                        <option>{{ __('E-commerce') }}</option>
                        <option>{{ __('Web platform / SaaS') }}</option>
                        <option>{{ __('Corporate website') }}</option>
                        <option>{{ __('Redesign / migration') }}</option>
                        <option>{{ __('Other') }}</option>
                    </select>
                    <p class="brief-error" data-error-for="project_type" hidden></p>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="b-audience">{{ __('Target audience') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                    <p class="brief-help">{{ __('Who will use this — B2B buyers, patients, staff, public visitors…?') }}</p>
                    <textarea id="b-audience" name="audience" rows="3" class="brief-input" placeholder="{{ __('Describe the main users and their goals') }}"></textarea>
                    <p class="brief-error" data-error-for="audience" hidden></p>
                </div>
            </fieldset>

            {{-- Step 3: Scope --}}
            <fieldset class="brief-step" data-brief-step="2" data-brief-step-title="{{ __('Scope & design') }}" hidden>
                <legend class="brief-step-title">{{ __('Scope & design') }}</legend>
                <p class="brief-step-hint">{{ __('List what the product must do. Rough notes are welcome — we turn them into a specification.') }}</p>

                <div class="brief-field">
                    <label class="brief-label" for="b-features">{{ __('Features & scope') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                    <p class="brief-help">{{ __('Bullet points work well: logins, payments, languages, integrations, admin tools…') }}</p>
                    <textarea id="b-features" name="features" rows="6" class="brief-input" placeholder="- User accounts&#10;- Product catalogue&#10;- …"></textarea>
                    <p class="brief-error" data-error-for="features" hidden></p>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="b-design">{{ __('Design & content notes') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                    <p class="brief-help">{{ __('Brand guidelines, reference sites, languages, or content you already have.') }}</p>
                    <textarea id="b-design" name="design_notes" rows="4" class="brief-input" placeholder="{{ __('Links, brand files, tone of voice, must-have pages…') }}"></textarea>
                    <p class="brief-error" data-error-for="design_notes" hidden></p>
                </div>
            </fieldset>

            {{-- Step 4: Plan --}}
            <fieldset class="brief-step" data-brief-step="3" data-brief-step-title="{{ __('Budget & timing') }}" hidden>
                <legend class="brief-step-title">{{ __('Budget & timing') }}</legend>
                <p class="brief-step-hint">{{ __('Ranges help us propose a realistic plan. “Not sure yet” is a valid answer.') }}</p>

                <div class="brief-grid">
                    <div class="brief-field">
                        <label class="brief-label" for="b-budget">{{ __('Budget') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                        <p class="brief-help">{{ __('Approximate investment for design and build.') }}</p>
                        <select id="b-budget" name="budget" class="brief-input">
                            <option value="">{{ __('Not sure yet') }}</option>
                            <option>€10k–25k</option>
                            <option>€25k–50k</option>
                            <option>€50k–100k</option>
                            <option>€100k+</option>
                        </select>
                        <p class="brief-error" data-error-for="budget" hidden></p>
                    </div>
                    <div class="brief-field">
                        <label class="brief-label" for="b-timeline">{{ __('Timeline') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                        <p class="brief-help">{{ __('Target launch or milestone — even a season is useful.') }}</p>
                        <input id="b-timeline" name="timeline" class="brief-input" placeholder="{{ __('e.g. Q2 launch') }}">
                        <p class="brief-error" data-error-for="timeline" hidden></p>
                    </div>
                </div>

                <div class="brief-field">
                    <label class="brief-label" for="b-message">{{ __('Anything else') }} <span class="brief-optional">{{ __('(optional)') }}</span></label>
                    <p class="brief-help">{{ __('Constraints, competitors, or questions you want us to cover on the first call.') }}</p>
                    <textarea id="b-message" name="message" rows="4" class="brief-input" placeholder="{{ __('Add any extra context here') }}"></textarea>
                    <p class="brief-error" data-error-for="message" hidden></p>
                </div>
            </fieldset>

            {{-- Step 5: Consent & send --}}
            <fieldset class="brief-step" data-brief-step="4" data-brief-step-title="{{ __('Review & send') }}" hidden>
                <legend class="brief-step-title">{{ __('Review & send') }}</legend>
                <p class="brief-step-hint">{{ __('Check the summary, confirm privacy consent, then send. You can still go back to edit.') }}</p>

                <div class="brief-summary" data-brief-summary aria-live="polite"></div>

                <div class="brief-field">
                    <label class="brief-check">
                        <input type="checkbox" name="consent_privacy" value="1" required class="brief-checkbox">
                        <span>
                            {{ __('I agree to the') }}
                            <a href="{{ locale_route('privacy') }}" class="brief-link">{{ __('privacy policy') }}</a>
                            <span class="brief-req">*</span>
                            <span class="brief-help-inline">{{ __('Required so we can store and reply to this brief.') }}</span>
                        </span>
                    </label>
                    <p class="brief-error" data-error-for="consent_privacy" hidden></p>
                </div>

                <div class="brief-field">
                    <label class="brief-check">
                        <input type="checkbox" name="consent_marketing" value="1" class="brief-checkbox">
                        <span>
                            {{ __('Optional marketing emails') }}
                            <span class="brief-help-inline">{{ __('Occasional updates — you can unsubscribe anytime.') }}</span>
                        </span>
                    </label>
                    <p class="brief-error" data-error-for="consent_marketing" hidden></p>
                </div>
            </fieldset>

            <p class="brief-status" data-form-status role="status" aria-live="polite"></p>

            <div class="brief-nav">
                <button type="button" class="brief-btn brief-btn-secondary" data-brief-back hidden>
                    {{ __('Back') }}
                </button>
                <button type="button" class="brief-btn brief-btn-primary" data-brief-next>
                    {{ __('Next') }}
                </button>
                <button type="submit" class="brief-btn brief-btn-primary" data-brief-submit hidden>
                    {{ __('Submit brief') }}
                </button>
            </div>
        </form>
    </div>
</section>
@endsection