# F-001 — De pagina zegt dat hij Engels is, terwijl de spelteksten Nederlands zijn

- **Soort:** bug
- **Ernst:** Laag
- **Status:** open
- **Gevonden:** 2026-12-09
- **Gevonden door:** sessie SPEC-006 (handmatige controle van SCR-05)
- **Gerelateerd:** `music-Lab/resources/views/app.blade.php:2`, `music-Lab/config/app.php:81`, AGENTS.md §6 (toegankelijkheid)

## Trigger

Open een willekeurige pagina van de applicatie en bekijk de HTML-bron. De spel-UI is Nederlands, maar het document wordt als Engels aangekondigd.

## Verwacht gedrag

Het `lang`-attribuut van de pagina past bij de taal van de inhoud, zodat een schermvoorlezer Nederlandse woorden Nederlands uitspreekt (WCAG 3.1.1). Voor de spelpagina's is dat `nl`.

## Werkelijk gedrag

`resources/views/app.blade.php` gebruikt `app()->getLocale()`. De standaardwaarde in `config/app.php` is `env('APP_LOCALE', 'en')`, waardoor de HTML begint met `<html lang="en">`.

## Reproduceren

1. Start de applicatie.
2. Open `/` of `/host/sessions/create`.
3. Bekijk de HTML-bron: `<html lang="en">`.

## Oorzaak

De starterkit staat op `en`; de spelteksten zijn later in het Nederlands geschreven zonder de locale of het `lang`-attribuut aan te passen.

## Oplossing

Nog niet opgelost. Een goede oplossing zet de locale voor de spelpagina's op `nl` en regelt Nederlandse validatie- en authteksten, of zet het `lang`-attribuut expliciet op `nl` zolang de optionele authpagina's Engels blijven. Dat raakt meerdere pagina's en vraagt een keuze; daarom is dit als bevinding vastgelegd en niet stilzwijgend meegenomen in SPEC-006.

## Bewijs

Handmatige controle van de HTML-bron op 2026-12-09.
