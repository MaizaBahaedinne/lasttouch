# Al Lamsa Al Akhera

Site vitrine (en, ar RTL, fr, de) et gestion interne (`/admin`) dans une seule application Laravel 13 + Filament 5.

- PHP 8.5 : `C:\php8.5\php.exe` (le `php` du PATH est un PHP 8.0 trop ancien).
- Base : MariaDB de `C:\xampp1`, port **3307**, base `allamsaalakhera`. Tests sur SQLite en memoire.
- Lancer : `C:\php8.5\php.exe artisan serve` ; apres un changement CSS : `npm run build`.
- Infos publiques et activites de la licence : `config/company.php`. Ne pas proposer d'activite hors licence.
- Animations : illustrations SVG dans `resources/views/site/motion` (une par service), CSS dans `motion.css`, mur de l'accueil dans `wall.js`. Tout doit rester lisible sans animation.
- Tout texte visible existe dans les 4 langues : `lang/*/site.php` et `lang/*/admin.php`.
- L'anglais est la langue de base (`/` ouvre `/en`) ; ordre : en, ar, fr, de.
- Realisations et demandes de devis se gerent dans `/admin`. Photos des clients : disque prive (`local`) ; photos du site : `SitePhoto::store` (WebP, sans GPS).
- Serveur : CyberPanel, guide `deploy/CYBERPANEL.md`. `public/build` est dans Git : lancer `npm run build` avant chaque push.
- Ne jamais copier la licence ou le contrat (passeport, signature) dans ce dossier.
