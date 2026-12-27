<svg viewBox="0 0 480 360" class="mg h-full w-full" data-motion aria-hidden="true" fill="none">
    <path d="M0 40h480l-70 280H70z" fill="#23513f"/>
    @foreach ([[196, 118, '#f6c9a3'], [140, 82, '#fbf7ee'], [78, 44, '#fff']] as [$rx, $ry, $fill])
        <g class="mg-lower" style="--i:{{ $loop->index }}">
            <ellipse class="mg-light" style="--i:{{ $loop->index }}" cx="240" cy="180" rx="{{ $rx + 9 }}" ry="{{ $ry + 7 }}" stroke="#fbf7ee" stroke-width="13" opacity=".8"/>
            <ellipse cx="240" cy="188" rx="{{ $rx }}" ry="{{ $ry }}" fill="#b9581d"/><ellipse cx="240" cy="180" rx="{{ $rx }}" ry="{{ $ry }}" fill="{{ $fill }}"/>
        </g>
    @endforeach
    <circle cx="240" cy="180" r="13" fill="#e8772e"/>
</svg>
