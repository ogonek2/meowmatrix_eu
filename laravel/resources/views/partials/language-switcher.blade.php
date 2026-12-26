@php
    $langLinks = \App\Support\Locale::switcherLinks();
    $switcherId = $switcherId ?? 'language-switcher-select';
@endphp
<div class="language-switcher" data-language-switcher>
    <label class="sr-only" for="{{ $switcherId }}">{{ __('Language') }}</label>
    <select
        id="{{ $switcherId }}"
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
