# T2 — Welke interactie en welk datamodel per puzzeltype?

- **Type:** prototype
- **Status:** beantwoord
- **Eigenaar:** eigenaar/opdrachtgever
- **Prerequisites:** T1 (beantwoord)
- **Gerelateerd:** [DEC-007](../besluiten/DEC-007-puzzeltype-c.md), [DEC-012](../besluiten/DEC-012-geluid-door-leerkracht.md), [DEC-005](../besluiten/DEC-005-individuele-spelers.md), FO §5, SPEC-002

## Vraag

Hoe werkt elk puzzeltype, en welk datamodel kan alle drie dragen?

## Antwoord

Vastgelegd in DEC-007:

| Type | Opdracht | Interactie | Aantal |
| --- | --- | --- | --- |
| A | Welk instrument hoor je? | **Leerkracht** speelt het geluid af (DEC-012); speler klikt één afbeelding aan | 2–4 opties |
| B | Welke soort is dit? | Instrument naar het juiste soortvak slepen; tikken kan ook | Soortvakken, één juist |
| C | Fragmenten aan instrumenten koppelen | 4 fragmenten naar 4 instrumenten slepen | **precies 4 paren, alles goed** |

Model:

- `Puzzle` (type, vraag, audio, afbeelding, positie)
- `PuzzleOption` (antwoordoptie of instrument, `is_correct`)
- `PuzzleFragment` (alleen C: audio + `correct_option_id`)
- `Attempt` (één per **speler** per puzzel; antwoord als JSON)

Spelers zijn individuen met een gebruikersnaam, geen accounts (DEC-005).

## Wat geen blokkade meer is

Het aantal soortvakken bij B en de precieze fragmenten zijn **inhoud**, geen schema. Die worden per puzzel in de data of de spec vastgelegd.

## Bewijs

DEC-007 + de gebouwde schermen en tests die elk type beoordelen, inclusief een gedeeltelijk juiste set bij C (2 van 4 goed, dus fout; 3 van 4 goed kan bij een permutatie niet voorkomen). De wireframes voor SCR-07/08/09 staan nog open; `Before the start/Puzzel B+C.png` is een ruwe schets.
