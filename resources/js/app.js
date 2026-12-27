import './motion';
import './viewer';
import './analytics';

// Menus : un seul ouvert a la fois, fermeture au clic exterieur ou avec Echap.
const menus = [...document.querySelectorAll('header details')];

document.addEventListener('click', (event) => {
    menus.forEach((menu) => menu.contains(event.target) || (menu.open = false));
});
document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    menus.filter((menu) => menu.open).forEach((menu) => {
        menu.open = false;
        menu.querySelector('summary').focus();
    });
});

// Charte graphique : copier le code d'une couleur.
document.querySelectorAll('[data-copy]').forEach((button) => button.addEventListener('click', async () => {
    const label = button.textContent;
    await navigator.clipboard.writeText(button.dataset.copy);
    button.textContent = button.dataset.done;
    setTimeout(() => { button.textContent = label; }, 1500);
}));

// Photos du formulaire : reduites dans le navigateur (envoi rapide, sans position GPS).
async function shrink(file) {
    try {
        const image = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const ratio = Math.min(1, 1600 / Math.max(image.width, image.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * ratio);
        canvas.height = Math.round(image.height * ratio);
        const context = canvas.getContext('2d');
        context.fillStyle = '#fff';
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.drawImage(image, 0, 0, canvas.width, canvas.height);
        const blob = await new Promise((done) => canvas.toBlob(done, 'image/jpeg', 0.8));
        return new File([blob], 'photo.jpg', { type: 'image/jpeg' });
    } catch {
        return file; // format illisible ici : le serveur repondra avec un message clair
    }
}

const form = document.querySelector('#quote-form');
form?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;
    button.textContent = button.dataset.sending;

    const input = form.elements['photos[]'];
    const files = new DataTransfer();
    for (const file of [...input.files].slice(0, 6)) files.items.add(await shrink(file));
    input.files = files.files;
    form.submit();
});
window.addEventListener('pageshow', (event) => event.persisted && form && location.reload());
