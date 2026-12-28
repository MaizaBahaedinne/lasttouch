# Al Lamsa Al Akhera

Site vitrine (en, ar RTL, fr, de) et gestion interne (`/admin`) dans une seule application Laravel 13 + Filament 5.

- PHP 8.5 : `C:\php8.5\php.exe` (le `php` du PATH est un PHP 8.0 trop ancien).
- Base : MariaDB de `C:\xampp1`, port **3307**, base `allamsaalakhera`. Tests sur SQLite en memoire.
- Lancer : `C:\php8.5\php.exe artisan serve` ; apres un changement CSS : `npm run build`.
- Infos publiques et activites de la licence : `config/company.php`. Ne pas proposer d'activite hors licence.
- Animations : illustrations SVG dans `resources/views/site/motion` (une par service), CSS dans `motion.css`, logo de l'accueil (mur ouvert et chambre finie) dans `motion/materials.blade.php`. Tout doit rester lisible sans animation.
- Couleurs : bleu #12406E, gris #9FADBA (jamais pour du texte sur fond clair), blanc casse #F7F9FB, gris clair #E4E9EE (deuxieme fond ; classes `ivory` et `cream` dans le code), police Alexandria. Charte de l'equipe : `/{langue}/brand`, logos dans `public/brand`.
- Tout texte visible existe dans les 4 langues : `lang/*/site.php`, `lang/*/brand.php` et `lang/*/admin.php`.
- L'anglais est la langue de base (`/` ouvre `/en`) ; ordre : en, ar, fr, de.
- Realisations et demandes de devis se gerent dans `/admin`. Photos des clients : disque prive (`local`) ; photos du site : `SitePhoto::store` (WebP, sans GPS), petites versions par `lasttouch:photos`.
- CRM dans `/admin` : demandes, clients, devis, factures, paiements, planning. Textes : `lang/*/crm.php` (ecrans) et `lang/*/document.php` (PDF, messages aux clients).
- Factures : brouillon modifiable, puis `Invoice::issue()` donne le numero et fige tout. Montants calcules en centimes dans `Billable`. TVA 5 % seulement si le TRN est rempli (Reglages de facturation).
- Agenda : `Support/Calendar` (CalDAV cPanel) ecrit les rendez-vous du site et lit les autres. PDF : `Support/Pdf` (mPDF, polices dans `resources/fonts`), liens signes `/documents/...`. Bandeau : `resources/images/document-band*.svg` (jamais de SVG dans le HTML : mPDF laisse des fichiers temporaires). Carte de visite : `design/business-card` (source HTML, PDF imprimeur 85 x 55 mm + 3 mm).
- SEO : `Support/Seo` (titres, schema.org), textes et questions dans `lang/*/seo.php`, images de partage `public/brand/og-*.png`. Google Analytics (`GOOGLE_ANALYTICS_ID`) et Tag Manager (`GOOGLE_TAG_MANAGER_ID`) ne se chargent qu'apres accord. Ne jamais inventer d'avis, de prix ou de delai. Suivi du chantier SEO : `docs/SEO-*.md`. « Interior fit-out » : nom de groupe seulement, pas un service.
- Partenaires (accueil et A propos) : `config/company.php` (`partners`), logos `public/brand/partners`, roles et points forts `site.trust` dans `lang/*/site.php`. N'ajouter qu'un partenaire confirme par l'utilisateur.
- Reseaux sociaux : page `/admin/social-links` (`Support/Social`), affiches dans le pied de page seulement si remplis.
- Serveur : CyberPanel, guide `deploy/CYBERPANEL.md`. `public/build` est dans Git : lancer `npm run build` avant chaque push.
- Ne jamais copier la licence ou le contrat (passeport, signature) dans ce dossier.
