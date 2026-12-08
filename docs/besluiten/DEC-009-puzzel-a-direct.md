# DEC-009 — Puzzel A verstuurt direct, zonder "Klaar"

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T2](../map/T2-puzzeltypen-datamodel.md), FO §5, SPEC-002, DEC-007
- **Vervangen door:** —

## Context

SPEC-002 ging ervan uit dat elke speler zijn keuze kon controleren en pas met **"Klaar"** verstuurde, zodat een misklik de enige poging niet meteen verbruikt. De eigenaar wil dat niet voor type A.

## Besluit

**Decision:** Bij **puzzel A** is er geen "Klaar"-knop. Een klik op een instrumentafbeelding is het antwoord en wordt direct ingestuurd. Een misklik is dus definitief; dat is bewust.

Type **B** en **C** houden een expliciete bevestiging: bij B na het plaatsen van het instrument, bij C met **"Klaar"** nadat alle vier fragmenten zijn gekoppeld. Dat is nodig omdat daar meerdere handelingen bij één antwoord horen. Voor B is dat bovendien bewust: direct na een drop versturen maakt de opdracht te moeilijk voor de doelgroep.

## Gevolgen

- De UI van SCR-07 heeft alleen afbeeldingen, geen afspeelknop en geen bevestigknop; het geluid bedient de leerkracht (DEC-012).
- De speler ziet na de klik meteen het wachtscherm (SPEC-003).
- De poging wordt direct server-side beoordeeld; er is geen tussenstand op de client.
- De drempel ligt lager: één klik, één antwoord. Dat past bij de klassikale quizvorm.
- De bevestiging bij B en C voorkomt dat een halve koppeling als antwoord telt.

## Bewijs

Acceptatiecriteria in SPEC-002: een klik op een A-afbeelding maakt direct één poging; er is geen Klaar-knop op SCR-07. Een test die na de klik controleert dat een tweede poging wordt geweigerd.
