@php
    $name = strtolower((string) ($name ?? ''));
    $class = $class ?? 'h-6 w-6';
    $map = [
        'heroicon-o-cube' => 'cube',
        'heroicon-o-globe-alt' => 'globe',
        'heroicon-o-code-bracket' => 'code',
        'heroicon-o-rocket-launch' => 'rocket',
        'heroicon-o-shopping-cart' => 'cart',
        'heroicon-o-paint-brush' => 'brush',
        'heroicon-o-cog-6-tooth' => 'cog',
        'heroicon-o-device-phone-mobile' => 'phone',
        'heroicon-o-chart-bar' => 'chart',
        'cube' => 'cube',
        'globe' => 'globe',
        'code' => 'code',
        'rocket' => 'rocket',
        'cart' => 'cart',
    ];
    $key = $map[$name] ?? 'spark';
@endphp
<svg class="{{ $class }}" viewBox="0 0 64 64" fill="none" aria-hidden="true">
    @switch($key)
        @case('cube')
            <path d="M8 20 L32 8 L56 20 L56 44 L32 56 L8 44 Z" stroke="currentColor" stroke-width="2.2"/>
            <path d="M32 8 V56 M8 20 L32 32 L56 20" stroke="currentColor" stroke-width="2.2"/>
            <rect x="46" y="8" width="6" height="6" fill="#d14836"/>
            @break
        @case('globe')
            <circle cx="32" cy="32" r="22" stroke="currentColor" stroke-width="2.2"/>
            <ellipse cx="32" cy="32" rx="10" ry="22" stroke="currentColor" stroke-width="2.2"/>
            <path d="M10 32 H54 M14 20 H50 M14 44 H50" stroke="currentColor" stroke-width="2.2"/>
            <rect x="48" y="10" width="6" height="6" fill="#d14836"/>
            @break
        @case('code')
            <path d="M22 16 L8 32 L22 48" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M42 16 L56 32 L42 48" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M36 12 L28 52" stroke="currentColor" stroke-width="2.2"/>
            <rect x="8" y="8" width="6" height="6" fill="#d14836"/>
            @break
        @case('rocket')
            <path d="M28 48 L20 56 M36 48 L44 56" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M32 8 C44 16 46 30 40 42 L24 42 C18 30 20 16 32 8 Z" stroke="currentColor" stroke-width="2.2"/>
            <circle cx="32" cy="26" r="4" stroke="currentColor" stroke-width="2"/>
            <path d="M24 42 C20 48 20 52 24 54 C28 50 30 46 32 42 C34 46 36 50 40 54 C44 52 44 48 40 42" stroke="currentColor" stroke-width="2.2"/>
            <rect x="46" y="10" width="6" height="6" fill="#d14836"/>
            @break
        @case('cart')
            <path d="M10 14 H16 L22 40 H48 L54 20 H20" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
            <circle cx="26" cy="50" r="4" stroke="currentColor" stroke-width="2.2"/>
            <circle cx="44" cy="50" r="4" stroke="currentColor" stroke-width="2.2"/>
            <rect x="48" y="8" width="6" height="6" fill="#d14836"/>
            @break
        @case('brush')
            <path d="M40 8 L56 24 L28 52 L12 52 L12 36 Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
            <path d="M34 14 L50 30" stroke="currentColor" stroke-width="2.2"/>
            <rect x="8" y="46" width="6" height="6" fill="#d14836"/>
            @break
        @case('cog')
            <circle cx="32" cy="32" r="8" stroke="currentColor" stroke-width="2.2"/>
            <path d="M32 10 V18 M32 46 V54 M10 32 H18 M46 32 H54 M16 16 L22 22 M42 42 L48 48 M48 16 L42 22 M22 42 L16 48" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            <rect x="46" y="8" width="6" height="6" fill="#d14836"/>
            @break
        @case('phone')
            <rect x="20" y="8" width="24" height="48" rx="4" stroke="currentColor" stroke-width="2.2"/>
            <path d="M28 14 H36 M28 50 H36" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            <rect x="46" y="10" width="6" height="6" fill="#d14836"/>
            @break
        @case('chart')
            <path d="M10 50 H54" stroke="currentColor" stroke-width="2.2"/>
            <path d="M16 50 V30 M28 50 V18 M40 50 V34 M52 50 V12" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
            <rect x="8" y="8" width="6" height="6" fill="#d14836"/>
            @break
        @default
            <path d="M32 8 L38 26 L56 32 L38 38 L32 56 L26 38 L8 32 L26 26 Z" stroke="currentColor" stroke-width="2.2" stroke-linejoin="round"/>
            <rect x="46" y="8" width="6" height="6" fill="#d14836"/>
    @endswitch
</svg>
