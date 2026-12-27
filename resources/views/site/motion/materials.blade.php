{{-- Le logo construit en matieres : bois, marbre, zellige, puis le dernier carreau en platre. --}}
<svg viewBox="0 0 600 600" class="materials h-auto w-full" aria-hidden="true" fill="none">
    <clipPath id="m-wood"><path d="M0 0h252v344H0z"/></clipPath>
    <clipPath id="m-marble"><path d="M0 352h252v248H0z"/></clipPath>
    <clipPath id="m-zellige"><path d="M260 352h340v248H260z"/></clipPath>
    <clipPath id="m-plaster"><path d="M300 0h144a156 156 0 0 1 156 156v144H300z"/></clipPath>

    <g class="m-piece" style="--i:0"><g clip-path="url(#m-wood)">
        <path d="M0 0h252v344H0z" fill="#6f6552"/>
        @foreach (range(0, 8) as $n)
            <path d="M{{ $n * 28 + 2 }} 0h24v344h-24z" fill="{{ ['#a39780', '#b1a58e', '#998d76'][$n * 2 % 3] }}"/>
            <path d="M{{ $n * 28 + 9 }} 0q{{ $n % 2 ? 5 : -3 }} 172 1 344M{{ $n * 28 + 18 }} 0q{{ $n % 2 ? -5 : 4 }} 120 0 344" stroke="#6f6552" stroke-opacity=".32" stroke-width="1.5"/>
        @endforeach
    </g></g>

    <g class="m-piece" style="--i:1"><g clip-path="url(#m-marble)">
        <path d="M0 352h252v248H0z" fill="#e6dccb"/>
        <g stroke="#a39780" stroke-linecap="round">
            <path d="M-10 420q50 6 78 46t70 40 60 50 70 34" stroke-width="5" stroke-opacity=".55"/>
            <path d="M68 466q30-40 72-44t60-40 70-30M138 506q-20 40-60 50t-50 50" stroke-width="2.5" stroke-opacity=".6"/>
            <path d="M140 422q30 30 66 24t60 20M-10 520q40-4 60 20M198 556q-20 20-16 54" stroke-width="1.5" stroke-opacity=".7"/>
        </g>
        <path d="M-10 432q50 6 74 46t70 40 60 50 70 34" stroke="#f5f1e9" stroke-width="8" stroke-opacity=".7"/>
    </g></g>

    {{-- Etoile a huit branches et croix : le motif zellige classique, pas de 85. --}}
    <g class="m-piece" style="--i:2"><g clip-path="url(#m-zellige)">
        <path d="M260 352h340v248H260z" fill="#5a6553"/>
        @foreach (range(0, 3) as $r)@foreach (range(0, 4) as $c)
            <g transform="translate({{ 260 + $c * 85 }} {{ 348.5 + $r * 85 }})">
                <path d="M0-41L12-29H29V-12L41 0 29 12V29H12L0 41-12 29H-29V12L-41 0-29-12V-29H-12z" fill="#414c3c" stroke="#d8cbb7" stroke-width="2.5"/>
                <path d="M0-20L6-14H14V-6L20 0 14 6V14H6L0 20-6 14H-14V6L-20 0-14-6V-14H-6z" fill="{{ ($r + $c) % 2 ? '#d8cbb7' : '#a39780' }}"/>
            </g>
        @endforeach @endforeach
    </g></g>

    <g class="m-last"><g clip-path="url(#m-plaster)">
        <path d="M300 0h300v300H300z" fill="#d8cbb7"/>
        @foreach ([26, 58, 90, 122] as $n)
            <path d="M{{ 300 + $n }} 300V{{ $n }}h{{ 144 - $n }}a{{ 156 - $n }} {{ 156 - $n }} 0 0 1 {{ 156 - $n }} {{ 156 - $n }}V300" stroke="#a39780" stroke-width="3"/>
            <path d="M{{ 304 + $n }} 300V{{ $n + 4 }}h{{ 140 - $n }}a{{ 152 - $n }} {{ 152 - $n }} 0 0 1 {{ 152 - $n }} {{ 152 - $n }}V300" stroke="#f5f1e9" stroke-width="5"/>
        @endforeach
    </g></g>
</svg>
