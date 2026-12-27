import { wall } from './wall';

const root = document.documentElement;
const reduced = matchMedia('(prefers-reduced-motion: reduce)');
const still = () => !root.classList.contains('motion');
const refreshers = [];

// Illustrations : animees seulement a l'ecran.
const scenes = [...document.querySelectorAll('[data-motion]')];
const onStage = new Set();
const updateScenes = () => scenes.forEach((s) => s.classList.toggle('run', onStage.has(s) && !still()));
const stage = new IntersectionObserver((entries) => {
    entries.forEach((e) => onStage[e.isIntersecting ? 'add' : 'delete'](e.target));
    updateScenes();
}, { threshold: 0.2 });
scenes.forEach((s) => stage.observe(s));
refreshers.push(updateScenes);

// Entrees : on observe le parent, car un element masque par clip-path n'est pas detecte.
const waiting = new Map();
const entry = new IntersectionObserver((entries) => entries.forEach((e) => {
    if (!e.isIntersecting) return;
    waiting.get(e.target).forEach((el, i) => setTimeout(() => el.classList.add('in'), i * 90));
    entry.unobserve(e.target);
}), { rootMargin: '0px 0px -12% 0px' });
document.querySelectorAll('[data-reveal]').forEach((el) => {
    waiting.set(el.parentElement, [...(waiting.get(el.parentElement) ?? []), el]);
});
waiting.forEach((_, parent) => entry.observe(parent));

// Services caches : ils defilent seuls jusqu'a ce que le visiteur en choisisse un.
const tour = document.querySelector('[data-tour]');
if (tour) {
    const items = [...tour.children];
    let chosen = false, inView = false;
    const activate = (item) => items.forEach((other) => other.classList.toggle('active', other === item));
    items.forEach((item) => ['pointerenter', 'focusin'].forEach((type) => item.addEventListener(type, () => {
        chosen = true;
        activate(item);
    })));
    new IntersectionObserver(([entry]) => { inView = entry.isIntersecting; }, { threshold: 0.4 }).observe(tour);
    setInterval(() => {
        if (chosen || !inView || still() || document.hidden) return;
        activate(items[(items.findIndex((item) => item.classList.contains('active')) + 1) % items.length]);
    }, 4000);
}

const canvas = document.querySelector('[data-wall]');
if (canvas) refreshers.push(wall(canvas, still));

// Galerie : le defilement vertical fait avancer les photos.
const gallery = document.querySelector('[data-gallery]');
const wide = matchMedia('(min-width: 64rem) and (min-height: 38rem)');
let travel = 0;
function setupGallery() {
    if (!gallery) return;
    const rail = gallery.querySelector('.rail');
    gallery.classList.remove('pinned');
    gallery.style.height = rail.style.transform = '';
    travel = 0;
    if (still() || !wide.matches) return;
    gallery.classList.add('pinned');
    travel = Math.max(0, rail.offsetWidth - root.clientWidth);
    gallery.style.height = `${travel + gallery.querySelector('.stage').offsetHeight}px`;
    follow();
}
gallery?.addEventListener('focusin', (event) => {
    const card = event.target.closest('figure');
    if (!travel || !card || !event.target.matches(':focus-visible')) return;
    gallery.querySelector('.stage').scrollLeft = 0;
    const cards = [...gallery.querySelectorAll('figure')];
    scrollTo({ top: gallery.offsetTop - 80 + travel * cards.indexOf(card) / Math.max(1, cards.length - 1) });
});

// Ligne des etapes : elle se remplit avec le defilement.
const steps = document.querySelector('[data-steps]');
let queued = false;
function follow() {
    queued = false;
    if (travel) {
        const done = Math.min(1, Math.max(0, (80 - gallery.getBoundingClientRect().top) / travel));
        gallery.querySelector('.rail').style.transform = `translateX(${(root.dir === 'rtl' ? 1 : -1) * done * travel}px)`;
    }
    if (steps) {
        const top = steps.getBoundingClientRect().top;
        steps.style.setProperty('--done', still() ? 1 : Math.min(1, Math.max(0, (innerHeight * 0.85 - top) / (innerHeight * 0.5))));
    }
}
addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(follow); } }, { passive: true });
refreshers.push(setupGallery, follow);

let width = innerWidth;
addEventListener('resize', () => { if (width !== innerWidth || wide.matches) { width = innerWidth; setupGallery(); follow(); } });
addEventListener('load', () => { setupGallery(); follow(); });

// Bouton du pied de page : arreter ou relancer les animations.
const toggle = document.querySelector('[data-motion-toggle]');
function apply() {
    const paused = localStorage.getItem('motion') === 'off' || (reduced.matches && localStorage.getItem('motion') !== 'on');
    root.classList.toggle('motion', !paused);
    if (toggle) {
        toggle.hidden = false;
        toggle.textContent = paused ? toggle.dataset.play : toggle.dataset.pause;
    }
    root.classList.add('live'); // sans ce script, rien n'est masque
    refreshers.forEach((refresh) => refresh());
}
toggle?.addEventListener('click', () => { localStorage.setItem('motion', still() ? 'on' : 'off'); apply(); });
reduced.addEventListener('change', apply);
apply();
