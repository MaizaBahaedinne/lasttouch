/**
 * Statistiques, chargees seulement apres accord. Aucun nom, numero ou message n'est envoye.
 * Code G-... : Google Analytics direct. Code GTM-... : Tag Manager (evenements dans dataLayer).
 */
const banner = document.querySelector('[data-consent]');

if (banner) {
    const id = banner.dataset.id;
    const tagManager = id.startsWith('GTM-');
    const page = { site_language: document.documentElement.lang };
    if (document.body.dataset.service) page.service = document.body.dataset.service;
    const read = () => { try { return localStorage.getItem('analytics'); } catch { return null; } };
    let loaded = false;
    let allowed = false;

    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    const track = (name, data = {}) => {
        if (!allowed) return;
        tagManager ? window.dataLayer.push({ event: name, ...page, ...data }) : gtag('event', name, { ...page, ...data });
    };

    const start = () => {
        allowed = true;
        window[`ga-disable-${id}`] = false;
        if (loaded) return gtag('consent', 'update', { analytics_storage: 'granted' });
        loaded = true;
        gtag('consent', 'default', { analytics_storage: 'granted', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
        if (tagManager) {
            window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' });
        } else {
            gtag('js', new Date());
            gtag('config', id, { allow_google_signals: false });
        }
        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/${tagManager ? 'gtm.js' : 'gtag/js'}?id=${encodeURIComponent(id)}`;
        document.head.append(script);

        if (page.service) track('service_view');
        // Demande de devis bien recue : la conversion la plus importante.
        if (document.querySelector('[data-lead-sent]')) track('quote_submit');
    };
    const stop = () => {
        allowed = false;
        window[`ga-disable-${id}`] = true;
        if (loaded) gtag('consent', 'update', { analytics_storage: 'denied' });
        const host = location.hostname.replace(/^www\./, '');
        document.cookie.split('; ').map((c) => c.split('=')[0]).filter((name) => name.startsWith('_ga')).forEach((name) => {
            document.cookie = `${name}=; Max-Age=0; path=/`;
            document.cookie = `${name}=; Max-Age=0; path=/; domain=.${host}`;
        });
    };

    const choice = read();
    if (choice === 'yes') start();
    banner.hidden = choice !== null;

    banner.addEventListener('click', (event) => {
        const answer = event.target.closest('[data-choice]')?.dataset.choice;
        if (!answer) return;
        try { localStorage.setItem('analytics', answer); } catch { /* navigation privee : demande a la page suivante */ }
        banner.hidden = true;
        answer === 'yes' ? start() : stop();
    });
    document.querySelector('[data-cookies]')?.addEventListener('click', () => {
        banner.hidden = false;
        banner.querySelector('button').focus();
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link) return;
        if (link.dataset.language) track('language_change', { new_language: link.dataset.language });
        else if (link.href.startsWith('tel:')) track('phone_click');
        else if (link.href.startsWith('https://wa.me/')) track('whatsapp_click');
        else if (link.href.startsWith('mailto:')) track('email_click');
    });
    document.addEventListener('photo', (event) => track('project_view', { project_id: event.detail }));
    document.querySelector('#quote-form')?.addEventListener('input', () => track('quote_start'), { once: true });
}
