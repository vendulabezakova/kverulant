# Návrhy (redesign kverulant.org)

Podklady z prezentace „Kverulant.org – redesign poznámky“. Slouží jako zadání pro kód, nejsou součástí šablony.

## mockups/
Obrázky návrhů: hlavička a rozbalené menu, patička (návrh 1 a návrh 2 s darovacím boxem), karty kauz a článků (počítač, mobil) a homepage (počítač ve dvou částech, mobil).

## prototypes/
HTML prototypy, ze kterých mockupy vznikly. Otevřou se dvojklikem.
- `header-footer.html`: hlavička, menu, patička (obě varianty).
- `homepage.html`: celá homepage. Texty v hranatých závorkách jsou placeholdery, obsah dodá Kverulant.
- `o-nas.html`: přehledová stránka O nás. Čísla jsou z výroční zprávy 2025 a z homepage. Medailonek (`razima-medailonek.webp`, výřez z fotky od Kverulantu) čeká na text od Vojty. Texty jsou návrh, chybějící údaje jsou v hranatých závorkách. Hlavička a patička jsou stejné jako v `homepage.html`.
- `karty.html`: karty kauz.
- `detail-kauzy.html` a `detail-clanku.html`: detail kauzy a detail článku (aktuality). Mají stejnou strukturu a společný vzhled v `detail.css`, liší se jen obsahem. Titulky a fakta jsou skutečné, zbytek je zástupný text.
- `detail-kauzy-kratky-perex.html`: starší náhled detailu kauzy s krátkým perexem. Používá `assets/css/article.css`.

Fotografie `p0–p2.png`, `razima-hero.webp` (desktop, postava z původní fotky, zvětšená a doostřená, na pozadí upraveném a rozšířeném pomocí AI) a `razima-hero-siroka.webp` (mobil, zvětšený a doostřený výřez) jsou fotky od Kverulantu, jen pro náhled prototypů. Do šablony nepatří a nahradí je kvalitnější fotky od Kverulantu.

Loga ve složce `design/prototypes/loga/` jsou ochranné známky jejich vlastníků (podporovatelé Kverulantu), použitá jen jako ukázka v prototypu. Finální výběr log a souhlas s jejich použitím na homepage určí Kverulant.

- `prototypes/logo/` jsou vektorová loga Kverulant.org (SVG vyříznutá z PDF, které poslal Kverulant): bez claimu, s claimem „Když s veřejností…“, „Hard core watchdog“ a „Založeno v roce 2009“. Prototyp homepage používá variantu s claimem „Když s veřejností…“.
