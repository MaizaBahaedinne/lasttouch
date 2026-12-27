<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <path d="M0 40h480l-70 280H70z" fill="#5a6553"/>
    @foreach ([[196, 118, '#d8cbb7'], [140, 82, '#f5f1e9'], [78, 44, '#fff']] as [$rx, $ry, $fill])
        <g class="mg-lower" style="--i:{{ $loop->index }}">
            <ellipse class="mg-light" style="--i:{{ $loop->index }}" cx="240" cy="180" rx="{{ $rx + 9 }}" ry="{{ $ry + 7 }}" stroke="#f5f1e9" stroke-width="13" opacity=".8"/>
            <ellipse cx="240" cy="188" rx="{{ $rx }}" ry="{{ $ry }}" fill="#8a7f69"/><ellipse cx="240" cy="180" rx="{{ $rx }}" ry="{{ $ry }}" fill="{{ $fill }}"/>
        </g>
    @endforeach
    <circle cx="240" cy="180" r="13" fill="#a39780"/>
</svg>
