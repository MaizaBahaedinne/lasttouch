<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <rect x="34" y="24" width="412" height="312" fill="#23513f"/>
    @foreach (range(0, 11) as $n)
        @continue($n === 6)
        <rect class="mg-lay" style="--i:{{ $n }}" x="{{ 40 + ($n % 4) * 101 }}" y="{{ 30 + intdiv($n, 4) * 101 }}" width="97" height="97" fill="{{ ($n + intdiv($n, 4)) % 2 ? '#fbf7ee' : '#f6c9a3' }}"/>
    @endforeach
    <path class="mg-last" d="M242 131h62a35 35 0 0 1 35 35v62h-97z" fill="#e8772e"/>
</svg>
