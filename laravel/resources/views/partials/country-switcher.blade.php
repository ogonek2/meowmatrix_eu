@php
    $links = \App\Support\Market::switcherLinks();
@endphp
<div class="country-switcher" data-country-switcher>
    <label class="sr-only" for="country-switcher-select">{{ __('Country site') }}</label>
    <select
        id="country-switcher-select"
        class="country-switcher-select"
        data-country-switcher-select
        aria-label="{{ __('Switch country site') }}"
    >
        @foreach($links as $link)
            <option value="{{ $link['url'] }}" @selected($link['current'])>
                {{ $link['label'] }} — {{ $link['host'] }}
            </option>
        @endforeach
    </select>
</div>