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
