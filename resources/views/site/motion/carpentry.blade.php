<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <clipPath id="wood{{ $id = uniqid() }}"><path d="M34 24h412v312H34z"/></clipPath><rect x="34" y="24" width="412" height="312" fill="#23513f"/>
    <g clip-path="url(#wood{{ $id }})">
        @foreach (range(0, 5) as $r)
            <g class="mg-slide" style="--i:{{ $r }}">
                @foreach ([0, 1, 2] as $c)<path transform="translate({{ 34 + $c * 210 - ($r % 3) * 70 }} {{ 24 + $r * 52.4 }})" d="M1 1h206v49H1z" fill="{{ ['#e8772e', '#ef9a5d', '#b9581d', '#f6c9a3'][($r * 2 + $c) % 4] }}"/><path transform="translate({{ 34 + $c * 210 - ($r % 3) * 70 }} {{ 24 + $r * 52.4 }})" d="M18 17h90M60 33h120" stroke="#8a3f12" stroke-width="2" opacity=".5"/>@endforeach
            </g>
        @endforeach
    </g>
</svg>
