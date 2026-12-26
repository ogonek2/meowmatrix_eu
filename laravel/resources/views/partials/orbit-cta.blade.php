@php
    $label = $label ?? 'Send request';
@endphp
<button type="button" class="orbit-cta group" data-consult-open aria-label="{{ $label }}">
    <svg class="orbit-cta-ring" viewBox="0 0 144 144" aria-hidden="true">
        <defs>
            <path id="orbit-path" d="M72,72 m-58,0 a58,58 0 1,1 116,0 a58,58 0 1,1 -116,0"/>
        </defs>
        <text fill="rgba(255,255,255,0.45)" font-size="9" font-family="JetBrains Mono, monospace" letter-spacing="3">
            <textPath href="#orbit-path" startOffset="0%">BOOK A CALL · GET IN TOUCH · BOOK A CALL · </textPath>
        </text>
    </svg>
    <span class="orbit-cta-label">{{ $label }} <span class="inline-block transition group-hover:translate-x-0.5" aria-hidden="true">→</span></span>
</button>
