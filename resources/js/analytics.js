/** Google Analytics : charge seulement apres accord. Aucun nom, numero ou message n'est envoye. */
const banner = document.querySelector('[data-consent]');

if (banner) {
    const id = banner.dataset.id;
    const read = () => { try { return localStorage.getItem('analytics'); } catch { return null; } };
    let started = false;

    window.dataLayer = window.dataLayer || [];
    function gtag() { window.dataLayer.push(arguments); }
    const track = (name, data) => { if (started && !window[`ga-disable-${id}`]) gtag('event', name, data); };

    const start = () => {
        window[`ga-disable-${id}`] = false;
        if (started) return;
        started = true;
        gtag('consent', 'default', { analytics_storage: 'granted', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
        gtag('js', new Date());
        gtag('config', id, { allow_google_signals: false });
        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(id)}`;
        document.head.append(script);
        // Demande de devis bien recue : la conversion la plus importante.
        if (document.querySelector('[data-lead-sent]')) track('generate_lead', { method: 'form' });
    };
    const stop = () => {
        window[`ga-disable-${id}`] = true;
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
        const href = event.target.closest('a')?.href ?? '';
        const method = href.startsWith('tel:') ? 'phone' : href.startsWith('https://wa.me/') ? 'whatsapp' : href.startsWith('mailto:') ? 'email' : null;
        if (method) track('contact', { method });
    });
}
