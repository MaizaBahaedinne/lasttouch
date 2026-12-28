// Visionneuse des photos : fleches, clavier et glissement du doigt.
const dialog = document.querySelector('dialog.viewer');
const links = [...document.querySelectorAll('a[data-photo]')];
let index = 0;

function show(next) {
    index = (next + links.length) % links.length;
    const image = dialog.querySelector('img').cloneNode();
    image.src = links[index].href;
    image.alt = links[index].querySelector('img').alt;
    dialog.querySelector('img').replaceWith(image);
    dialog.querySelector('p').textContent = image.alt;
    document.dispatchEvent(new CustomEvent('photo', { detail: links[index].dataset.photo }));
}

if (dialog && links.length) {
    const forward = document.dir === 'rtl' ? -1 : 1;
    links.forEach((link, i) => link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        event.preventDefault();
        show(i);
        dialog.showModal();
    }));
    dialog.querySelector('[data-close]').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-next]').addEventListener('click', () => show(index + 1));
    dialog.querySelector('[data-previous]').addEventListener('click', () => show(index - 1));
    dialog.addEventListener('click', (event) => event.target === dialog && dialog.close());
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') show(index + forward);
        if (event.key === 'ArrowLeft') show(index - forward);
    });
    let from = 0;
    dialog.addEventListener('touchstart', (event) => { from = event.changedTouches[0].clientX; }, { passive: true });
    dialog.addEventListener('touchend', (event) => {
        const move = event.changedTouches[0].clientX - from;
        if (Math.abs(move) > 50) show(index + (move < 0 ? forward : -forward));
    });
}
