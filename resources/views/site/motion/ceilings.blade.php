<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <path d="M0 40h480l-70 280H70z" fill="#1d4744"/>
    @foreach ([[196, 118, '#cfd5cf'], [140, 82, '#e9ece8'], [78, 44, '#fff']] as [$rx, $ry, $fill])
        <g class="mg-lower" style="--i:{{ $loop->index }}">
            <ellipse class="mg-light" style="--i:{{ $loop->index }}" cx="240" cy="180" rx="{{ $rx + 9 }}" ry="{{ $ry + 7 }}" stroke="#ffd98a" stroke-width="13" opacity=".8"/>
            <ellipse cx="240" cy="188" rx="{{ $rx }}" ry="{{ $ry }}" fill="#8f9a93"/><ellipse cx="240" cy="180" rx="{{ $rx }}" ry="{{ $ry }}" fill="{{ $fill }}"/>
        </g>
    @endforeach
    <circle cx="240" cy="180" r="13" fill="#b4552d"/>
</svg>
