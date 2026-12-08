# DEC-010 — Deelname: geen late join, leerkracht kan een speler verwijderen

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T10](../map/T10-vastgelopen-sessie.md), SPEC-001, SPEC-006, DEC-005, DEC-006
- **Vervangen door:** —

## Context

T10 liet twee punten open: mag een kind laat joinen, en mag de leerkracht een speler verwijderen? Beide zijn nu beantwoord.

## Besluit

**Decision:**

1. **Late join is niet toegestaan.** Joinen kan alleen zolang de sessie in `waiting` staat. Na de start wordt een nieuwe speler geweigerd met een Nederlandse melding.
2. De leerkracht **kan een speler verwijderen**, ook tijdens het spel.
3. Een verwijderde speler telt **niet meer mee** in de sessie en in de klasstatistiek ("x van y goed"). Zijn deelname-token is daarna ongeldig.
4. Verwijderen tijdens de vraagfase kan de voorwaarde "alle spelers hebben geantwoord" laten sluiten; de sessie gaat dan gewoon naar de onthulling (DEC-003).
5. De leerkracht ziet op het sessiescherm per speler een verwijderknop, met een bevestiging.

## Gevolgen

- De sessie kent een expliciete lijst met actieve spelers; verwijderen is een statuswijziging, geen harde delete van de historie.
- De statistiek telt alleen spelers die op dat moment in de sessie zitten.
- Een verwijderd kind dat herlaadt, krijgt geen toegang meer en moet opnieuw joinen — wat na de start niet meer kan. Dat is bewust.
- Er is geen "opnieuw toelaten"-knop in de eerste versie.

## Bewijs

Acceptatiecriteria in SPEC-001 (join na de start wordt geweigerd) en SPEC-006 (speler verwijderen, statistiek en telling kloppen). Een test met drie spelers waarbij er één wordt verwijderd voordat de laatste antwoordt.
