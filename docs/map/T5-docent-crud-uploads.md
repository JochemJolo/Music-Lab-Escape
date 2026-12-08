# T5 — Scope docent-CRUD en uploads

- **Type:** menselijk gesprek
- **Status:** beantwoord
- **Eigenaar:** eigenaar/opdrachtgever
- **Prerequisites:** T2 (beantwoord)
- **Gerelateerd:** [DEC-011](../besluiten/DEC-011-seed-set-en-schaal.md), FO §9, TO §7, SPEC-010

## Vraag

Het oude projectplan zet de leerkrachtomgeving op "zou moeten" en noemt "audio en iconen toevoegen". Het FO noemt "puzzel toevoegen" en "audio en afbeeldingen uploaden" als use case. Wat is de echte scope?

- Vaste, meegeleverde puzzels, of zelf puzzels maken?
- Puzzels los beheren, of per puzzelset?
- Uploads van audio en afbeeldingen: welke formaten, welke limiet, waar opgeslagen?
- Wie mag puzzels delen tussen scholen?
- Mag een leerkracht een puzzel verwijderen waar al pogingen naar verwijzen?

## Antwoord

Vastgelegd in DEC-011:

- De eerste versie werkt met een **vaste, meegeleverde puzzelset** (seed).
- **Geen** puzzel-CRUD, **geen** uploads en **geen** beheerscherm in v1.
- Puzzels en media worden met de applicatie meegeleverd en gezaaid.
- SPEC-010 wordt **uitgesteld** naar een latere versie.
- De tabellen `PuzzleSet`, `Puzzle`, `PuzzleOption` en `PuzzleFragment` blijven nodig; alleen de beheer-UI vervalt.

Daarmee vervalt ook het grootste security-oppervlak (uploads) voor de eerste versie.

## Bewijs

DEC-011 + SPEC-010 op uitgesteld + een speelbare sessie met de seed-set zonder beheerscherm.
