# DEC-003 — Spelverloop: automatische overgang, één poging, eindscherm "EINDE"

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T4](../map/T4-spelregels-score-tijd.md), [T10](../map/T10-vastgelopen-sessie.md), SPEC-003, SPEC-004, SPEC-005
- **Vervangen door:** —

## Context

DEC-002 koos voor een klassikale flow, maar liet de regels open: wie bepaalt de overgang, wanneer komt de onthulling, mag een speler opnieuw proberen, en wat staat er op het eindscherm. T4 vroeg om die beslissing.

> **Aangepast 2026-12-08:** [DEC-005](DEC-005-individuele-spelers.md) verving "groepje" door **speler** (elk kind op een eigen scherm). [DEC-006](DEC-006-geforceerd-doorgaan.md) voegde de knop **"Doorgaan"** toe voor de leerkracht. [DEC-008](DEC-008-volgende-puzzel.md) bepaalde dat de leerkracht na de onthulling op **"Volgende"** drukt. De regels hieronder gelden dus per speler, met die drie toevoegingen.

## Besluit

**Decision:**

1. De sessie gaat **automatisch** naar de onthulling zodra **elke speler** in de sessie een antwoord heeft ingestuurd. Er is geen timer; de leerkracht kan wel geforceerd doorgaan (DEC-006). Na de onthulling start de leerkracht de volgende puzzel met "Volgende" (DEC-008).
2. Op dat moment krijgen alle spelers de **onthulling**: goed of fout, met het juiste antwoord.
3. Na de onthulling is een nieuwe poging **niet** toegestaan. Een speler heeft één antwoord per puzzel.
4. Het eindscherm toont alleen **"EINDE"**. Geen tijd, geen score, geen aantal pogingen, geen felicitatie.
5. De leerkracht ziet per puzzel **hoeveel spelers het goed hadden** (SCR-17).

## Gevolgen

- De sessie kent de fasen `question` → `revealed` → volgende puzzel → … → `finished`.
- De overgang is een **server-side** gebeurtenis: de laatste ingestuurde poging triggert de onthulling. De client stuurt nooit "volgende".
- `Attempt` is één per speler per puzzel. Meerdere pogingen zijn niet nodig.
- Tijd meten is niet nodig voor het eindscherm. `created_at` blijft alleen voor diagnostiek.
- Het **voortgangsscherm** (SCR-13) en het **resultatenoverzicht** (SCR-15) vervallen: de leerkracht ziet de klassestatistiek al op SCR-17.
- **Randgeval:** als een speler nooit antwoordt, komt de sessie vast te zitten. Opgelost met de knop "Doorgaan" in [DEC-006](DEC-006-geforceerd-doorgaan.md).

## Aannames en open vragen

- "Alle personen in de sessie" is geïnterpreteerd als **alle spelers**. Elk kind speelt op een eigen scherm met alleen een gebruikersnaam (DEC-005).
- Een ingestuurd antwoord staat **direct vast**. Mag een speler het nog wijzigen voordat de onthulling komt? Nu: nee. Als dat wel moet, verandert het pogingmodel.

## Bewijs

Acceptatiecriteria in SPEC-003 (één poging, antwoord vast), SPEC-004 (auto-overgang bij de laatste poging, onthulling, geforceerd doorgaan) en SPEC-005 (eindscherm toont "EINDE"). Een test met twee spelers waarbij de eerste wacht en de tweede de overgang triggert.
