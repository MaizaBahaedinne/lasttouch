#!/usr/bin/env bash
# Installe ou met a jour le site sur un VPS CyberPanel (OpenLiteSpeed).
# Le depot est deja clone dans /home/DOMAINE/... et son fichier .env est deja rempli.
# Usage, en root : bash deploy/install.sh
set -euo pipefail

stop() { echo "ERREUR : $*" >&2; exit 1; }

main() {
    local app site domain vhost owner php="" v ext missing="" modules root key
    app="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd -P)"
    [ "$(id -u)" = 0 ] || stop "lancer ce script en root (sudo -i)."
    [[ "$app" =~ ^/home/([^/]+)/.+ ]] || stop "le depot doit etre dans /home/DOMAINE/ (ici : $app)."
    domain="${BASH_REMATCH[1]}"
    site="/home/$domain"
    vhost="/usr/local/lsws/conf/vhosts/$domain/vhost.conf"

    owner="$(stat -c %U "$site")"
    [ "$owner" != root ] || owner="$(stat -c %U "$site/public_html")"
    [ "$owner" != root ] || stop "utilisateur du site introuvable : $site appartient a root."

    # 1. PHP
    for v in 85 84; do
        if [ -x "/usr/local/lsws/lsphp$v/bin/php" ]; then php="/usr/local/lsws/lsphp$v/bin/php"; break; fi
    done
    [ -n "$php" ] || stop "PHP 8.5 ou 8.4 manque (voir deploy/CYBERPANEL.md, etape 1)."
    modules="$("$php" -m)"
    for ext in ctype curl dom exif fileinfo gd iconv intl mbstring openssl pdo_mysql phar tokenizer xmlreader zip; do
        grep -qix "$ext" <<<"$modules" || missing="$missing $ext"
    done
    [ -z "$missing" ] || stop "extensions manquantes pour $php :$missing (voir deploy/CYBERPANEL.md, etape 1)."

    # 2. Reglages
    [ -f "$app/.env" ] || stop "$app/.env manque (modele dans deploy/CYBERPANEL.md, etape 2)."
    for key in APP_ENV=production APP_DEBUG=false; do
        grep -Eq "^${key%%=*}=[\"']?${key#*=}[\"']?[[:space:]]*$" "$app/.env" || stop "mettre $key dans $app/.env"
    done
    grep -Eq "^APP_URL=[\"']?https://" "$app/.env" || stop "mettre APP_URL=https://$domain dans $app/.env"
    [ -f "$app/public/build/manifest.json" ] || stop "public/build manque : l'envoyer dans Git depuis l'ordinateur."
    echo "Domaine : $domain | PHP : $php | utilisateur : $owner"

    # 3. Seul le dossier public/ doit etre visible sur Internet
    root="\$VH_ROOT${app#"$site"}/public"
    if [ -f "$vhost" ]; then
        if ! grep -Fxq "$root" <(sed -nE 's#^[[:space:]]*docRoot[[:space:]]+([^[:space:]]+).*#\1#p' "$vhost" | sed 's#/$##'); then
            cp -p "$vhost" "$vhost.before-$(date +%s)"
            sed -Ei "s#^([[:space:]]*docRoot[[:space:]]+).*#\1$root#" "$vhost"
            echo "docRoot : $root (ancien fichier garde a cote)"
        fi
        grep -Eq 'lsphp8[45]/bin/lsphp' "$vhost" || echo "ATTENTION : choisir PHP 8.5 ou 8.4 pour $domain dans CyberPanel."
        systemctl restart lsws
    else
        echo "ATTENTION : $vhost introuvable. Regler le docRoot a la main : $root"
    fi

    # 4. Application, executee avec l'utilisateur du site et jamais en root
    chown -R "$owner:$owner" "$app"/{*,.[!.]*}
    chmod 600 "$app/.env"
    cd "$app"
    as() { runuser -u "$owner" -- env HOME="$site" "$@"; }
    rm -f bootstrap/cache/*.php
    if [ ! -f "$site/composer.phar" ]; then
        curl -fsSL https://getcomposer.org/download/latest-stable/composer.phar -o "$site/composer.phar"
        echo "$(curl -fsSL https://getcomposer.org/download/latest-stable/composer.phar.sha256)  $site/composer.phar" | sha256sum -c --quiet \
            || { rm -f "$site/composer.phar"; stop "telechargement de Composer incorrect."; }
        chown "$owner:$owner" "$site/composer.phar"
    fi
    as "$php" "$site/composer.phar" install --no-dev --optimize-autoloader --no-interaction
    grep -Eq '^APP_KEY=.+' .env || as "$php" artisan key:generate --force
    as "$php" artisan migrate --force || stop "base de donnees : verifier les lignes DB_ de $app/.env"
    [ -e public/storage ] || as "$php" artisan storage:link
    # Cree l'administrateur et les premieres photos, la premiere fois seulement.
    as "$php" artisan db:seed --force
    as "$php" artisan lasttouch:photos
    as "$php" artisan optimize

    echo "TERMINE : https://$domain et https://$domain/admin"
    echo "Si une ligne 'Admin: ... / ...' est affichee plus haut, noter ce mot de passe : il ne reviendra pas."
}

main "$@"
