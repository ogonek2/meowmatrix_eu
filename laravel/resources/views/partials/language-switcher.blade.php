@php
    $langLinks = \App\Support\Locale::switcherLinks();
@endphp
<div class="language-switcher" data-language-switcher>
    <label class="sr-only" for="language-switcher-select">{{ __('Language') }}</label>
    <select
        id="language-switcher-select"
        class="language-switcher-select country-switcher-select"
        data-language-switcher-select
        aria-label="{{ __('Switch language') }}"
    >
        @foreach($langLinks as $link)
            <option value="{{ $link['url'] }}" @selected($link['current'])>
                {{ $link['label'] }}
            </option>
        @endforeach
    </select>
</div>
