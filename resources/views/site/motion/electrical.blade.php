<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <path d="M-20 310H90V210h70M160 210V50h290" stroke="#7d9f8f" stroke-width="9"/>
    <path class="mg-flow mg-fast" d="M-20 310H90V210h70V50h290" stroke="#fbf7ee" stroke-width="9" stroke-linecap="round" stroke-dasharray="14 106"/>
    <rect x="52" y="172" width="76" height="76" rx="6" fill="#fbf7ee"/><circle cx="78" cy="210" r="7" fill="#0f2f24"/><circle cx="102" cy="210" r="7" fill="#0f2f24"/>
    @foreach ([[220, 150], [320, 220], [420, 150]] as [$x, $y])
        <path d="M{{ $x }} 50V{{ $y - 34 }}" stroke="#7d9f8f" stroke-width="5"/>
        <g class="mg-light" style="--i:{{ $loop->index }}"><circle cx="{{ $x }}" cy="{{ $y }}" r="62" fill="#fbf7ee" opacity=".13"/><circle cx="{{ $x }}" cy="{{ $y }}" r="42" fill="#fbf7ee" opacity=".22"/></g>
        <circle cx="{{ $x }}" cy="{{ $y }}" r="23" fill="#ffffff"/><path d="M{{ $x - 15 }} {{ $y - 36 }}h30v20h-30z" fill="#e8772e"/>
    @endforeach
</svg>
