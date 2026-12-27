<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <rect x="34" y="24" width="412" height="312" fill="#6f6552"/>
    @foreach (range(0, 6) as $r)@foreach (range(0, 4) as $c)<rect x="{{ max(34, 38 + $c * 104 - ($r % 2) * 52) }}" y="{{ 28 + $r * 44.4 }}" width="{{ $c === 0 && $r % 2 ? 48 : ($c === 4 ? ($r % 2 ? 44 : 0) : 98) }}" height="39" fill="{{ ($r + $c) % 3 ? '#8a7f69' : '#a39780' }}"/>@endforeach @endforeach
    <rect class="mg-spread" x="34" y="24" width="300" height="312" fill="#f5f1e9"/>
    <g class="mg-trowel"><path d="M318 70h30v220h-30z" fill="#838c79"/><path d="M348 164h34v-20h62v72h-62v-20h-34z" fill="#d8cbb7"/></g>
</svg>
