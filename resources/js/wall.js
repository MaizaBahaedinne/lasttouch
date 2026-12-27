/**
 * Mur vivant de l'accueil : la photo est decoupee en carreaux ; ceux qui sont
 * proches du pointeur s'ouvrent et montrent les tuyaux et cables en service.
 */
const PIPES = [
    { d: [[-1, 1.5], [2.5, 1.5], [2.5, 3.5], [5.5, 3.5], [5.5, 0.5], [12, 0.5]], w: 0.3, c: ['#7d3519', '#b4552d', '#ffe0cf'] },
    { d: [[0.5, 12], [0.5, 5.5], [3.5, 5.5], [3.5, 7.5], [12, 7.5]], w: 0.3, c: ['#7d3519', '#b4552d', '#ffe0cf'] },
    { d: [[-1, 4.5], [1.5, 4.5], [1.5, 2.5], [4.5, 2.5], [4.5, 5.5], [12, 5.5]], w: 0.09, c: ['#6f8f8b', '#6f8f8b', '#ffd98a'] },
    { d: [[1.5, -1], [1.5, 0.5], [3.5, 0.5], [3.5, 1.5], [6.5, 1.5], [6.5, 12]], w: 0.09, c: ['#6f8f8b', '#6f8f8b', '#ffd98a'] },
];

export function wall(canvas, still) {
    const box = canvas.parentElement;
    const photo = box.querySelector('img');
    const context = canvas.getContext('2d');
    const rtl = document.dir === 'rtl';
    let width, height, size, tiles, last, start = null, frame = 0, visible = true, pointer = null, seen = -9999;

    // Bord irregulier du cote du texte, comme un carrelage en cours de pose.
    const ragged = (column, row) => column === 0 ? row % 3 !== 1 : column === 1 && row % 4 === 2;

    function layout() {
        const ratio = Math.min(devicePixelRatio || 1, 2);
        width = box.clientWidth;
        height = box.clientHeight;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        const columns = width < 560 ? 5 : 7;
        size = width / columns;
        const rows = Math.ceil(height / size);
        last = { column: columns - 3, row: Math.max(1, Math.floor(rows / 2) - 1) };
        const old = tiles;
        tiles = [];
        for (let row = 0; row < rows; row++) for (let column = 0; column < columns; column++) {
            tiles.push({ column, row, open: old || still() ? (ragged(column, row) ? 1 : 0) : 1 });
        }
    }

    const left = (column) => rtl ? width - (column + 1) * size : column * size;

    function behind(time) {
        context.fillStyle = '#0a2220';
        context.fillRect(0, 0, width, height);
        context.save();
        if (rtl) { context.translate(width, 0); context.scale(-1, 1); }
        context.scale(size, size);
        for (const { d, w, c } of PIPES) {
            const path = new Path2D();
            path.moveTo(...d[0]);
            for (let i = 1; i < d.length - 1; i++) path.arcTo(...d[i], ...d[i + 1], 0.35);
            path.lineTo(...d.at(-1));
            context.setLineDash([]);
            context.lineCap = 'butt';
            context.strokeStyle = c[0]; context.lineWidth = w; context.stroke(path);
            context.strokeStyle = c[1]; context.lineWidth = w * 0.7; context.stroke(path);
            context.lineCap = 'round';
            context.setLineDash(w > 0.2 ? [0.2, 0.3] : [0.12, 1.4]);
            context.lineDashOffset = -time * (w > 0.2 ? 0.0009 : 0.0022);
            context.strokeStyle = c[2]; context.lineWidth = w * (w > 0.2 ? 0.2 : 1); context.stroke(path);
        }
        context.restore();
    }

    function paint(time) {
        behind(time);
        if (!photo?.naturalWidth) return;
        const scale = Math.max(width / photo.naturalWidth, height / photo.naturalHeight);
        const offsetX = (width - photo.naturalWidth * scale) / 2, offsetY = (height - photo.naturalHeight * scale) / 2;
        for (const tile of tiles) {
            const squeeze = Math.cos(tile.open * Math.PI / 2);
            if (squeeze < 0.02) continue;
            const x = left(tile.column), y = tile.row * size;
            context.save();
            context.beginPath();
            context.rect(x + size * (1 - squeeze) / 2, y, size * squeeze, size);
            context.clip();
            context.translate(x + size / 2, 0);
            context.scale(squeeze, 1);
            context.translate(-x - size / 2, 0);
            context.drawImage(photo, offsetX, offsetY, photo.naturalWidth * scale, photo.naturalHeight * scale);
            context.fillStyle = `rgb(10 34 32 / ${tile.open * 0.75})`;
            context.fillRect(x, y, size, size);
            context.strokeStyle = 'rgb(10 34 32 / .35)';
            context.strokeRect(x, y, size, size);
            context.restore();
        }
    }

    // Le dernier carreau, en cuivre, tombe a sa place puis montre la photo.
    function finalTile(age) {
        const time = (age - 1500) / 650;
        if (time <= 0 || age > 3300) return;
        const ease = Math.min(1, time) ** 3;
        const leaving = Math.max(0, (age - 2700) / 600);
        context.save();
        context.translate(left(last.column) + size / 2, (last.row + 0.5) * size - (1 - ease) * size * 1.5);
        context.rotate((1 - ease) * 0.7);
        context.scale((2 - ease) * Math.cos(Math.min(1, leaving) * Math.PI / 2), 2 - ease);
        context.globalAlpha = Math.min(1, time * 3);
        context.fillStyle = '#b4552d';
        context.beginPath();
        context.roundRect(-size / 2, -size / 2, size, size, [0, size * 0.5, 0, 0]);
        context.fill();
        context.restore();
        const wave = (time - 1) / 1.1;
        if (wave > 0 && wave < 1) {
            context.strokeStyle = `rgb(224 138 95 / ${1 - wave})`;
            context.lineWidth = 5;
            const side = size * (1 + wave * 2.4);
            context.strokeRect(left(last.column) + (size - side) / 2, last.row * size + (size - side) / 2, side, side);
            context.lineWidth = 1;
        }
    }

    function tick(now) {
        frame = 0;
        start ??= now;
        const age = now - start;
        let lens = null;
        if (age > 3400) {
            // Sans souris, l'ouverture se promene toute seule.
            lens = pointer && now - seen < 2500 ? pointer
                : { x: width * (0.55 + 0.33 * Math.sin(age / 2600)), y: height * (0.5 + 0.33 * Math.sin(age / 1900)) };
        }
        for (const tile of tiles) {
            const isLast = tile.column === last.column && tile.row === last.row;
            let target = ragged(tile.column, tile.row) ? 1 : 0;
            if (age < (isLast ? 2850 : 250 + (tile.row + tile.column) * 85)) target = 1;
            if (lens && Math.hypot(left(tile.column) + size / 2 - lens.x, (tile.row + 0.5) * size - lens.y) < size * 1.15) target = 1;
            tile.open += (target - tile.open) * 0.12;
        }
        paint(now);
        finalTile(age);
        play();
    }

    function play() {
        if (!frame && visible && !document.hidden && !still()) frame = requestAnimationFrame(tick);
    }
    function refresh() {
        if (still()) {
            cancelAnimationFrame(frame);
            frame = 0;
            tiles.forEach((tile) => { tile.open = ragged(tile.column, tile.row) ? 1 : 0; });
            paint(0);
        } else play();
    }

    layout();
    new ResizeObserver(() => { layout(); refresh(); }).observe(box);
    new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; play(); }).observe(box);
    document.addEventListener('visibilitychange', play);
    box.addEventListener('pointermove', (event) => {
        const area = canvas.getBoundingClientRect();
        pointer = { x: event.clientX - area.left, y: event.clientY - area.top };
        seen = performance.now();
    });
    const ready = () => { canvas.hidden = false; refresh(); };
    photo && !photo.complete ? photo.addEventListener('load', ready, { once: true }) : ready();

    return refresh;
}
