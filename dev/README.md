# Lokální test (Docker)

Spustí WordPress s databází na tvém počítači, s rodičovskou šablonou a naším child theme.

## Před prvním spuštěním
1. Nainstaluj Docker (Ubuntu: `sudo apt install docker.io docker-compose-v2` a přidej se do skupiny `docker`).
2. Rozbal ZIP rodičovské šablony tak, aby složka byla v `dev/parent/kverulant` (v gitu není, je v `.gitignore`).

## Spuštění
```bash
docker compose up -d
./dev/setup.sh
```
Web: http://localhost:8080, správa: http://localhost:8080/wp-admin (admin / admin).

## Další dny
`docker compose up -d` (data zůstanou). Změny v kódu child theme se projeví po obnovení stránky.

## Smazání všeho a znovu
```bash
docker compose down -v
```

## Chybové hlášky (ladění)
Test běží s `WP_DEBUG`, ale hlášky se nezobrazují na stránce (rodičovská šablona jich vypisuje několik, třeba o zastaralých skriptech pro IE). Zapisují se do logu:

```bash
docker compose exec wordpress tail -n 50 /var/www/html/wp-content/debug.log
```

Nastavení v `docker-compose.yml` se použije jen při první instalaci. Na už běžící test ho přepneš jednou:

```bash
docker compose run --rm wpcli wp config set WP_DEBUG_DISPLAY false --raw
docker compose run --rm wpcli wp config set WP_DEBUG_LOG true --raw
```
