<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <path d="M-20 310H90V210h70M160 210V50h290" stroke="#7fa6cd" stroke-width="9"/>
    <path class="mg-flow mg-fast" d="M-20 310H90V210h70V50h290" stroke="#f7f9fb" stroke-width="9" stroke-linecap="round" stroke-dasharray="14 106"/>
    <rect x="52" y="172" width="76" height="76" rx="6" fill="#f7f9fb"/><circle cx="78" cy="210" r="7" fill="#12406e"/><circle cx="102" cy="210" r="7" fill="#12406e"/>
    @foreach ([[220, 150], [320, 220], [420, 150]] as [$x, $y])
        <path d="M{{ $x }} 50V{{ $y - 34 }}" stroke="#7fa6cd" stroke-width="5"/>
        <g class="mg-light" style="--i:{{ $loop->index }}"><circle cx="{{ $x }}" cy="{{ $y }}" r="62" fill="#f7f9fb" opacity=".13"/><circle cx="{{ $x }}" cy="{{ $y }}" r="42" fill="#f7f9fb" opacity=".22"/></g>
        <circle cx="{{ $x }}" cy="{{ $y }}" r="23" fill="#ffffff"/><path d="M{{ $x - 15 }} {{ $y - 36 }}h30v20h-30z" fill="#9fadba"/>
    @endforeach
</svg>
