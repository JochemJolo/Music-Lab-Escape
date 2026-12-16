# DEC-011 — Eerste versie: vaste seed-set en minimaal 30 spelers per sessie

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T5](../map/T5-docent-crud-uploads.md), [T3](../map/T3-realtime-sessiestate.md), [T8](../map/T8-deployment-database.md), SPEC-010
- **Vervangen door:** —

## Context

T5 vroeg of de leerkracht puzzels en media zelf beheert of dat de eerste versie met een vaste set start. Daarnaast gaf de eigenaar een schaaleis: een sessie moet 30 of meer spelers aankunnen.

## Besluit

**Decision:**

1. De **eerste versie** werkt met een **vaste, meegeleverde puzzelset** (seed). Er is geen beheerscherm voor puzzels, geen upload van audio of afbeeldingen, en geen puzzel-CRUD.
2. Puzzels en media worden met de applicatie meegeleverd en in de database gezaaid.
3. **SPEC-010 (puzzels en media beheren) wordt uitgesteld** naar een latere versie.
4. Een sessie moet **minstens 30 spelers** aankunnen, met ruimte voor meer. Dat is een eis voor de eerste versie, niet een nice-to-have.

## Gevolgen

- Geen uploadpijplijn, geen opslagbeleid en geen bestandsvalidatie in v1; dat verkleint het security-oppervlak.
- De `PuzzleSet`- en `Puzzle`-tabellen blijven nodig; alleen de beheer-UI vervalt.
- Media staan als vaste bestanden in de repository of in de seed; de exacte vorm staat in het TO.
- De schaaleis van 30+ spelers weegt mee in [T3](../map/T3-realtime-sessiestate.md) (polling) en [T8](../map/T8-deployment-database.md) (database en deployment).
- De acceptatietest moet met minimaal 30 gelijktijdige spelers worden uitgevoerd, niet met 8.

## Bewijs

T5 is beantwoord; SPEC-010 staat op uitgesteld. Een sessie met de seed-set is zonder beheerscherm speelbaar. De feature-test `HostSessionTest::test_session_screen_shows_the_code_and_thirty_active_players` maakt 30 spelers aan en controleert dat het sessiescherm ze toont; dat is **geen** belastingstest met 30+ gelijktijdige browsers. Die acceptatietest staat nog open en hoort bij T3/T8.
