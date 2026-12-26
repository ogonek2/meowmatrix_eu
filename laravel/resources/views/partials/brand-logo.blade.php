@php
    $compact = $compact ?? false;
    $invert = $invert ?? false; // unused on light site; keep for flexibility
@endphp
<span class="brand">
    <img
        src="/images/badger-logo-dark.png"
        alt=""
        class="brand-mark {{ $compact ? 'h-8 md:h-9' : '' }}"
        width="120"
        height="58"
    >
    <span class="brand-name">MEOW<span>MATRIX</span></span>
</span>
