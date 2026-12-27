{{-- Le logo raconte le metier : le L montre l'interieur du mur, la derniere piece montre la chambre finie. --}}
@php
    $pipes = [
        ['M84 246V470a60 60 0 0 0 60 60H610', ['#5a6875', '#9fadba', '#e4e9ee']],
        ['M168 246V382a44 44 0 0 0 44 44H406a44 44 0 0 0 44-44V340', ['#1b5189', '#2f74b5', '#7fa6cd']],
    ];
    $collars = [[84, 300, 0], [84, 452, 0], [168, 300, 0], [150, 530, 1], [410, 530, 1], [560, 530, 1], [222, 426, 1], [398, 426, 1], [450, 362, 0]];
@endphp
<svg viewBox="0 0 600 600" class="materials h-auto w-full" aria-hidden="true" fill="none">
    <defs>
        <clipPath id="m-wall"><path d="M0 0h252v348h348v252H0z"/></clipPath>
        <clipPath id="m-room"><path d="M300 0h144a156 156 0 0 1 156 156v144H300z"/></clipPath>
        <clipPath id="m-arch"><path d="M334 264V152a42 42 0 0 1 84 0v112z"/></clipPath>
        <linearGradient id="m-deep" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#164c82"/><stop offset="1" stop-color="#0a2542"/></linearGradient>
        <linearGradient id="m-paint" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#c3cdd7"/><stop offset="1" stop-color="#e4e9ee"/></linearGradient>
        <linearGradient id="m-metal" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#f7f9fb"/><stop offset="1" stop-color="#8493a1"/></linearGradient>
        <linearGradient id="m-blade" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e4e9ee"/><stop offset="1" stop-color="#9fadba"/></linearGradient>
        <radialGradient id="m-glow"><stop stop-color="#fff" stop-opacity=".95"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
    </defs>

    <g class="m-piece" style="--i:0"><g clip-path="url(#m-wall)">
        <path d="M0 0h600v600H0z" fill="url(#m-deep)"/>
        {{-- Ossature du mur --}}
        <g fill="#2465a4" fill-opacity=".22"><path d="M0 0h18v600H0zM234 0h18v600h-18zM0 582h600v18H0zM252 348h348v14H252zM486 348h16v252h-16z"/></g>

        {{-- Eau : conduites, coudes et colliers --}}
        @foreach ($pipes as [$path, [$dark, $mid, $light]])
            <path d="{{ $path }}" stroke="#061a30" stroke-opacity=".45" stroke-width="36" transform="translate(7 9)"/>
            <path d="{{ $path }}" stroke="{{ $dark }}" stroke-width="36"/>
            <path d="{{ $path }}" stroke="{{ $mid }}" stroke-width="26" transform="translate(-2 -2)"/>
            <path d="{{ $path }}" stroke="{{ $light }}" stroke-width="7" transform="translate(-7 -7)"/>
        @endforeach
        @foreach ($collars as [$x, $y, $flat])
            <g transform="translate({{ $x }} {{ $y }}){{ $flat ? ' rotate(-90)' : '' }}"><rect x="-24" y="-8" width="48" height="16" rx="3" fill="#5a6875"/><rect x="-24" y="-8" width="48" height="{{ $flat ? 16 : 6 }}" rx="3" fill="#d6dee5" fill-opacity="{{ $flat ? .55 : .9 }}"/></g>
        @endforeach

        <path d="M46 224h160v34H46z" fill="url(#m-metal)"/>

        {{-- Vanne --}}
        <g transform="translate(280 530)"><circle cx="4" cy="6" r="40" fill="#061a30" fill-opacity=".4"/><circle r="34" stroke="#e4e9ee" stroke-width="10"/><path d="M0-32V32M-28-16 28 16M-28 16 28-16" stroke="#e4e9ee" stroke-width="7"/><circle r="10" fill="#12406e" stroke="#f7f9fb" stroke-width="4"/></g>

        {{-- Manometre --}}
        <g transform="translate(320 414)"><circle cx="3" cy="5" r="37" fill="#061a30" fill-opacity=".4"/><circle r="35" fill="#f7f9fb" stroke="url(#m-metal)" stroke-width="7"/><path d="M-20 12A23 23 0 1 1 20 12" stroke="#9fadba" stroke-width="4" stroke-dasharray="3 6"/><g class="m-needle"><path d="M0 0 13-17" stroke="#12406e" stroke-width="4" stroke-linecap="round"/><circle r="24" fill="none"/></g><circle r="5" fill="#12406e"/></g>

        {{-- Electricite : boite et cables vers la chambre --}}
        <path d="M526 440V340M544 440V340M562 440V340" stroke="#061a30" stroke-opacity=".4" stroke-width="6" transform="translate(4 4)"/>
        <path d="M526 440V340" stroke="#f7f9fb" stroke-width="5"/><path d="M544 440V340" stroke="#7fa6cd" stroke-width="5"/><path d="M562 440V340" stroke="#9fadba" stroke-width="5"/>
        <rect x="514" y="412" width="66" height="72" rx="6" fill="#061a30" fill-opacity=".4"/><rect x="510" y="406" width="66" height="72" rx="6" fill="url(#m-metal)"/><path d="m547 418-16 26h12l-5 22 17-28h-12z" fill="#12406e"/>

        {{-- Ventilation --}}
        <circle cx="131" cy="124" r="92" fill="#061a30" fill-opacity=".4"/><circle cx="126" cy="116" r="92" fill="url(#m-metal)"/><circle cx="126" cy="116" r="78" fill="#0a2542"/>
        <g class="m-spin"><circle cx="126" cy="116" r="78" fill="none"/>@foreach (range(0, 5) as $n)<path d="M126 116C106 92 108 58 134 42c18 14 18 48-8 74z" fill="url(#m-blade)" transform="rotate({{ $n * 60 }} 126 116)"/>@endforeach</g>
        <g stroke="#d6dee5" stroke-opacity=".5" stroke-width="2.5"><circle cx="126" cy="116" r="56"/><circle cx="126" cy="116" r="34"/></g>
        <circle cx="126" cy="116" r="17" fill="url(#m-metal)"/>
    </g></g>

    <g class="m-last"><g clip-path="url(#m-room)">
        <path d="M300 0h300v300H300z" fill="url(#m-paint)"/>
        {{-- Corniche en platre --}}
        <path d="M300 9h144a147 147 0 0 1 147 147v144" stroke="#9fadba" stroke-width="18"/><path d="M300 21h144a135 135 0 0 1 135 135v144" stroke="#6f7d8b" stroke-width="3"/><path d="M300 28h144a128 128 0 0 1 128 128v144" stroke="#f7f9fb" stroke-width="5"/>
        {{-- Niche en zellige --}}
        <path d="M326 264V152a50 50 0 0 1 100 0v112z" fill="#f7f9fb"/>
        <g clip-path="url(#m-arch)"><path d="M330 100h92v170h-92z" fill="#2465a4"/>
            @foreach (range(0, 5) as $r)@foreach (range(0, 3) as $c)
                <g transform="translate({{ 334 + $c * 28 }} {{ 124 + $r * 28 }}) scale(.33)"><path d="M0-41 12-29H29V-12L41 0 29 12V29H12L0 41-12 29H-29V12L-41 0-29-12V-29H-12z" fill="#12406e" stroke="#d6dee5" stroke-width="5"/><path d="M0-20 6-14H14V-6L20 0 14 6V14H6L0 20-6 14H-14V6L-20 0-14-6V-14H-6z" fill="#f7f9fb"/></g>
            @endforeach @endforeach
        </g>
        {{-- Sol --}}
        <path d="M300 264h300v36H300z" fill="#8493a1"/><path d="M300 276h300M300 288h300M352 264v12M452 264v12M552 264v12M392 276v12M502 276v12M330 288v12M438 288v12M540 288v12" stroke="#5a6875" stroke-opacity=".55" stroke-width="1.5"/><path d="M300 256h300v8H300z" fill="#f7f9fb"/>
        {{-- Lampe --}}
        <circle class="m-lamp" cx="502" cy="128" r="104" fill="url(#m-glow)"/>
        <path d="M502 44v48" stroke="#12406e" stroke-width="3"/><path d="M492 43h20v6h-20z" fill="#12406e"/><path d="M470 120a32 32 0 0 1 64 0z" fill="#12406e"/><path d="M490 120a12 12 0 0 0 24 0z" fill="#fff"/>
        {{-- Fauteuil --}}
        <ellipse cx="502" cy="282" rx="62" ry="6" fill="#0a2542" fill-opacity=".3"/>
        <path d="M462 268v14M542 268v14" stroke="#0a2542" stroke-width="5" stroke-linecap="round"/>
        <path d="M464 250v-38a22 22 0 0 1 22-22h32a22 22 0 0 1 22 22v38z" fill="#1b5189"/><rect x="466" y="232" width="72" height="24" rx="8" fill="#2f74b5"/><path d="M448 232a11 11 0 0 1 22 0v18h64v-18a11 11 0 0 1 22 0v30a8 8 0 0 1-8 8H456a8 8 0 0 1-8-8z" fill="#12406e"/>
    </g></g>
</svg>
