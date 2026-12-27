<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <rect x="40" y="50" width="250" height="260" rx="10" fill="#5a6553"/><circle cx="165" cy="180" r="102" fill="#2f382b" stroke="#f5f1e9" stroke-width="8"/>
    <g class="mg-turn mg-quick"><circle cx="165" cy="180" r="92" fill="#2f382b"/>
        @foreach ([0, 90, 180, 270] as $a)<path transform="rotate({{ $a }} 165 180)" d="M165 180q-46-34-22-84 42 6 44 48 0 22-22 36z" fill="#d8cbb7"/>@endforeach
    </g><circle cx="165" cy="180" r="16" fill="#f5f1e9"/>
    <g stroke-linecap="round" stroke-width="10">
        @foreach ([95, 150, 205, 260] as $y)<path class="mg-flow" d="M320 {{ $y }}q35-26 70 0t70 0 70 0" stroke="{{ $loop->even ? '#d8cbb7' : '#838c79' }}" stroke-dasharray="70 50"/>@endforeach
    </g>
</svg>
