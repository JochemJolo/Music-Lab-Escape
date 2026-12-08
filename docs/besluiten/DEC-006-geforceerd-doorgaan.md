# DEC-006 — Leerkracht kan geforceerd doorgaan

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T10](../map/T10-vastgelopen-sessie.md), DEC-003, DEC-005
- **Vervangen door:** —

## Context

DEC-003 laat de sessie automatisch doorgaan zodra elke speler heeft geantwoord. Als één kind wegvalt, blijft de hele klas wachten. T10 vroeg om een regel.

## Besluit

**Decision:**

1. De leerkracht heeft een knop **"Doorgaan"** die de sessie naar de onthulling dwingt, ook als niet alle spelers hebben geantwoord.
2. De knop is zichtbaar zolang de sessie in de vraagfase zit én niet iedereen heeft geantwoord.
3. Spelers die niet hebben geantwoord, krijgen **geen** poging. Zij zien wel de onthulling.
4. Niet-beantwoord telt als **niet goed** in de klasstatistiek.
5. Na het forceren worden late inzendingen **geweigerd**, omdat de sessie niet meer in de vraagfase zit.

## Gevolgen

- De sessie-overgang kent twee triggers: de laatste poging, of de leerkrachtknop. Beide zetten dezelfde fase `question` → `revealed`.
- De leerkracht ziet welke spelers nog niet hebben geantwoord.
- Er is geen timer en geen automatische timeout: de leerkracht beslist.
- Een speler zonder poging verschijnt in de statistiek als "niet goed", niet als "onbekend".

## Open detail

Besloten in [DEC-010](DEC-010-deelname-regels.md): de leerkracht **kan** een speler verwijderen, ook tijdens het spel. Zie daar voor de gevolgen voor de statistiek en het token.

## Bewijs

Acceptatiecriteria in SPEC-004: forceer met één speler die niet antwoordt, controleer dat de onthulling komt, dat de statistiek "x van y goed" klopt en dat een late inzending wordt geweigerd.
