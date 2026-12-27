# Installer lasttouch.ae sur CyberPanel

Commandes a lancer en root (`sudo -i`) sur le VPS. Le depot est clone dans
`/home/lasttouch.ae/public_html` ; adapter le chemin s'il est ailleurs.

## 1. PHP 8.5 et extensions

Ubuntu :

    apt update
    apt install -y git unzip lsphp85 lsphp85-common lsphp85-mysql lsphp85-curl lsphp85-intl

AlmaLinux / Rocky :

    dnf install -y git unzip lsphp85 lsphp85-common lsphp85-mysqlnd lsphp85-gd lsphp85-mbstring lsphp85-xml lsphp85-process lsphp85-intl

Si `lsphp85` est introuvable, remplacer `85` par `84` partout.
Le script d'installation donne le nom des extensions qui manquent encore.

Dans CyberPanel : *Websites > List Websites > Manage*, choisir la meme version de PHP.
Dans *PHP > Edit PHP Configs* : `upload_max_filesize = 16M` et `post_max_size = 64M`.

## 2. Fichier .env

    nano /home/lasttouch.ae/public_html/.env

    APP_NAME="Last Touch"
    APP_ENV=production
    APP_KEY=
    APP_DEBUG=false
    APP_URL=https://lasttouch.ae
    APP_LOCALE=en
    APP_FALLBACK_LOCALE=en
    LOG_CHANNEL=daily
    LOG_LEVEL=error
    DB_CONNECTION=mariadb
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE='nom_de_la_base'
    DB_USERNAME='utilisateur'
    DB_PASSWORD='mot_de_passe'
    SESSION_DRIVER=database
    SESSION_SECURE_COOKIE=true
    CACHE_STORE=database
    QUEUE_CONNECTION=sync
    FILESYSTEM_DISK=local
    COMPANY_EMAIL=contact@lasttouch.ae
    MAIL_MAILER=smtp
    MAIL_SCHEME=smtps
    MAIL_HOST=mail.lasttouch.ae
    MAIL_PORT=465
    MAIL_USERNAME=contact@lasttouch.ae
    MAIL_PASSWORD='mot_de_passe_de_la_boite'
    MAIL_FROM_ADDRESS=contact@lasttouch.ae
    MAIL_FROM_NAME="Last Touch"
    CALDAV_URL=https://mail.lasttouch.ae:2080/calendars/contact@lasttouch.ae/calendar

`APP_KEY` reste vide : le script le remplit. Ne plus le changer ensuite.

## 3. Installer

    git config --global --add safe.directory /home/lasttouch.ae/public_html
    cd /home/lasttouch.ae/public_html
    git pull
    bash deploy/install.sh

Noter le mot de passe administrateur affiche a la fin.

## 4. Verifier

    for u in /en /admin/login /.env /.git/HEAD; do curl -s -o /dev/null -w "$u %{http_code}\n" https://lasttouch.ae$u; done

Attendu : 200, 200, puis 403 ou 404 pour les deux derniers.

## Mail et agenda

    cd /home/lasttouch.ae/public_html
    runuser -u "$(stat -c %U .)" -- /usr/local/lsws/lsphp85/bin/php artisan lasttouch:check

Attendu : `E-mail : OK` et `Agenda : OK`. Une attente puis une erreur de connexion veut
dire que le pare-feu du VPS bloque les ports sortants 465 (mail) ou 2080 (agenda).

## Mettre a jour

Sur l'ordinateur : `npm run build`, puis commit et push. Sur le VPS :

    mysqldump nom_de_la_base > /root/lasttouch-$(date +%F).sql
    cd /home/lasttouch.ae/public_html && git pull && bash deploy/install.sh

Les photos ajoutees depuis `/admin` et les demandes des clients sont conservees.

## En cas d'erreur

    tail -n 50 /home/lasttouch.ae/public_html/storage/logs/laravel-*.log

## Google, Bing et statistiques

Dans le `.env` du serveur (tout est facultatif, rien ne s'affiche si c'est vide) :

```
APP_ENV=production
APP_URL=https://lasttouch.ae
GOOGLE_ANALYTICS_ID=G-XXXXXXXXXX
GOOGLE_SITE_VERIFICATION=
BING_SITE_VERIFICATION=
COMPANY_PROFILES=https://lien-google-maps,https://lien-instagram
```

- `APP_URL` doit etre exactement l'adresse publique : le site y renvoie `http://`, `www.` et `/index.php`.
- Verification : mettre seulement le code (la valeur de `content="..."`), pas toute la balise. Inutile si la verification se fait par DNS.
- Apres chaque changement du `.env` : `bash deploy/install.sh`.
- Sitemap a envoyer : `https://lasttouch.ae/sitemap.xml`.
