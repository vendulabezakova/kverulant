#!/usr/bin/env bash
# Nastaví testovací WordPress: instalace, aktivace child theme, menu, ukázkové kauzy a domovská stránka.
# Spouštěj z kořene repa po `docker compose up -d`.
set -euo pipefail

wp() { docker compose run --rm -T wpcli wp "$@"; }

echo "Čekám na databázi..."
for i in $(seq 1 30); do
  if wp db check >/dev/null 2>&1; then break; fi
  sleep 2
done

if ! wp core is-installed >/dev/null 2>&1; then
  wp core install --url=http://localhost:8080 --title="Kverulant test" \
    --admin_user=admin --admin_password=admin --admin_email=test@example.com --skip-email
fi

wp theme activate kverulant-child
wp option update blogname "Kverulant.org"
wp rewrite structure '/%postname%/' --hard

# Kategorie kauz (taxonomii a typ „cases“ registruje rodič)
wp term create casecategory "Aktuální kauzy" --slug=aktualni-kauzy || true
wp term create casecategory "Dokončené kauzy" --slug=dokoncene-kauzy || true

# Ukázkové kauzy (jen pro test, ne obsah webu)
for n in 1 2 3; do
  id=$(wp post create --post_type=cases --post_status=publish --post_title="Testovací kauza $n" --porcelain)
  wp post term set "$id" casecategory aktualni-kauzy
done
id=$(wp post create --post_type=cases --post_status=publish --post_title="Testovací dokončená kauza" --porcelain)
wp post term set "$id" casecategory dokoncene-kauzy

# Domovská stránka se šablonou Home Template
home=$(wp post create --post_type=page --post_status=publish --post_title="Domů" --porcelain)
wp post meta update "$home" _wp_page_template home-template.php
wp option update show_on_front page
wp option update page_on_front "$home"

# Menu pro lokaci primary
wp menu delete "Hlavní" >/dev/null 2>&1 || true
wp menu create "Hlavní"
k=$(wp menu item add-custom "Hlavní" "Kauzy" "#" --porcelain)
wp menu item add-custom "Hlavní" "Aktuální" "http://localhost:8080/" --parent-id="$k" >/dev/null
wp menu item add-custom "Hlavní" "Dokončené" "http://localhost:8080/" --parent-id="$k" >/dev/null
wp menu item add-custom "Hlavní" "Aktuality" "http://localhost:8080/" >/dev/null
o=$(wp menu item add-custom "Hlavní" "O nás" "#" --porcelain)
wp menu item add-custom "Hlavní" "O Kverulantovi" "http://localhost:8080/" --parent-id="$o" >/dev/null
wp menu item add-custom "Hlavní" "Kverulantovi dárci" "http://localhost:8080/" --parent-id="$o" >/dev/null
wp menu item add-custom "Hlavní" "Kontakt" "http://localhost:8080/" --parent-id="$o" >/dev/null
z=$(wp menu item add-custom "Hlavní" "Zapojte se" "#" --porcelain)
wp menu item add-custom "Hlavní" "Občasník" "http://localhost:8080/" --parent-id="$z" >/dev/null
wp menu item add-custom "Hlavní" "E-shop" "http://localhost:8080/" --parent-id="$z" >/dev/null
wp menu location assign "Hlavní" primary

bash "$(dirname "$0")/setup-footer.sh"

echo "Hotovo: http://localhost:8080  (admin / admin: http://localhost:8080/wp-admin)"
