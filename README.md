# Kverulant: child theme

Redesign kverulant.org jako child theme nad rodičovskou šablonou `kverulant` (repozitář `wp-theme-kverulant`).

## Pravidla
- Mění se vzhled, UX a SEO, **obsah webu se nemění**.
- Texty, které nejsou známé, zůstávají v hranatých závorkách (`[doplnit]`).
- Barvy, mezery a velikosti jsou v `assets/css/tokens.css`, v komponentách se nepíšou natvrdo.

## Struktura
- `style.css`: hlavička child theme (název, rodič, verze).
- `functions.php`: načtení stylů.
- `assets/css/tokens.css`: návrhové tokeny.

## Náhled pro klienta (GitHub Pages)
Úvodní stránka `index.html` odkazuje na prototypy a náhledy komponent. Stránky mají `noindex`, aby se neobjevily ve vyhledávání. Do šablony se `design/`, `preview/` ani `index.html` při nasazení nenahrávají.

## Hlavička
`header.php` přepisuje hlavičku rodiče. Zachovává to, co rodič potřebuje (`wp_head`, `body_class`, otevřené `#wrapper` a `#content`, cookie lišta, jQuery, reklamní zóna), a mění jen samotnou hlavičku. Menu se bere z lokace `primary` (Vzhled → Menu), vykresluje ho `KV_Nav_Walker` ze `inc/`. Plovoucí sociální sítě a původní banner k daru a tlačítko Nahoru jsou nahrazené novými (`kv-float-donate`, `kv-top`).

## Patička
`footer.php` přepisuje patičku rodiče (Návrh 1, bez boxu k daru). Zachovává uzavření `#content` a `#wrapper`, oblast widgetů patičky, `wp_footer()` a skripty rodiče pod `</html>`. Styly jsou v `assets/css/footer.css`.

- **Web:** sloupec se bere z menu v lokaci „Patička: sloupec Web“ (Vzhled → Menu). Položka s CSS třídou `kv-lang-en` (u „About Kverulant“) dostane vlajku a `lang="en"`. Třídy se v menu zapínají v Zobrazení obrazovky → CSS třídy.
- **Sítě:** adresy se berou z nastavení rodiče (Nastavení → Social Links settings). Ikona se zobrazí jen u vyplněné adresy. Ikona podcastu bere adresu z volby `kv_podcast_url` (zatím bez pole v administraci).
- **Newsletter:** formulář odesílá na Mailchimp (`u` a `id` z původního odkazu v patičce rodiče), odpověď se otevře v novém okně.
- **Výpis z rejstříku:** odkaz je v proměnné `$kv_registry` na začátku `footer.php`.
- Lokální test: `./dev/setup-footer.sh` nastaví logo, menu Patička a vzorové adresy sítí.
