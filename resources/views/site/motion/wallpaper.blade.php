<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <clipPath id="wall{{ $id = uniqid() }}"><path d="M34 24h412v336H34z"/></clipPath><rect x="34" y="24" width="412" height="312" fill="#5a6553"/>
    <g clip-path="url(#wall{{ $id }})">
        @foreach ([0, 1, 2] as $s)
            <g @if ($s === 2) class="mg-unroll" @endif>
                <rect x="{{ 34 + $s * 137.5 }}" y="24" width="137" height="300" fill="{{ $s === 1 ? '#e9e1d3' : '#f5f1e9' }}"/>
                @foreach (range(0, 3) as $r)<path transform="translate({{ 102.5 + $s * 137.5 }} {{ 64 + $r * 76 }})" d="M0-32l9 23 23 9-23 9-9 23-9-23-23-9 23-9z" fill="{{ ($r + $s) % 2 ? '#a39780' : '#838c79' }}"/>@endforeach
                @if ($s === 2)<rect x="302" y="312" width="152" height="26" rx="13" fill="#d8cbb7"/>@endif
            </g>
        @endforeach
    </g>
</svg>
