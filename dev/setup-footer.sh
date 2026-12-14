#!/usr/bin/env bash
# Nastaví v testovacím WordPressu to, co potřebuje patička: logo, menu Patička a ukázkové adresy sítí.
# Je opakovatelný (menu smaže a vytvoří znovu). Spouštěj z kořene repa po `docker compose up -d`.
set -euo pipefail

wp() { docker compose run --rm -T wpcli wp "$@"; }
site=http://localhost:8080

# Logo z repa (na ostrém webu je v Customizeru rodiče; týká se i hlavičky)
wp theme mod set kverulant_logo "$site/wp-content/themes/kverulant-child/design/prototypes/logo.png"

# Menu Patička (sloupec Web). „About Kverulant“ má třídu kv-lang-en → vlajka a lang="en".
wp menu delete "Patička" >/dev/null 2>&1 || true
wp menu create "Patička"
for t in "Kauzy" "Aktuality" "O nás" "Zapojte se" "Aprílové vtipy"; do
  wp menu item add-custom "Patička" "$t" "$site/" >/dev/null
done
wp menu item add-custom "Patička" "About Kverulant" "$site/" --classes=kv-lang-en >/dev/null
wp menu location assign "Patička" kv_footer

# Sítě: ukázkové adresy (jen pro test). Facebook je skutečný, ostatní jsou vzorové.
wp option update facebook_url "https://www.facebook.com/Kverulant.org/"
wp option update twitter_url "https://example.org/x"
wp option update youtube_url "https://example.org/youtube"
wp option update insta_url "https://example.org/instagram"
wp option update linkedin_url "https://example.org/linkedin"
wp option update kv_podcast_url "https://example.org/podcast"

echo "Hotovo: patička je nastavená, otevři $site"
