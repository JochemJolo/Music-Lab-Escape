# DEC-002 — Spelvorm uit het projectplan, vraagtypen en contentmodel uit het FO

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T1](../map/T1-documentautoriteit.md), [T2](../map/T2-puzzeltypen-datamodel.md), [T4](../map/T4-spelregels-score-tijd.md), [T9](../map/T9-verhaal-ruimtes.md)
- **Vervangen door:** —
- **Vervangt:** [DEC-001](DEC-001-documentautoriteit.md) (afgewezen)

## Context

Er zijn twee beschrijvingen van het spel die elkaar tegenspreken: het projectplan (klassikale quiz) en het functioneel ontwerp (escape room met drie ruimtes). DEC-001 stelde voor het FO in alles leidend te maken. De eigenaar kiest een andere verdeling: de spelvorm blijft die van het projectplan, maar de inhoud wordt die van het FO.

## Besluit

**Decision:** De **spelvorm, schermen, flow en rollen** volgen het projectplan: klassikaal, docentgestuurd en synchroon. De **vraagtypen** volgen het FO §5: puzzel A (instrument horen), B (soort kiezen) en C (fragmenten koppelen). Het **contentmodel** volgt het FO, met één uitzondering: er is geen `Room`-entiteit en geen ruimtevoortgang.

Verdeling per domein:

| Domein | Leidend document |
| --- | --- |
| Spelvorm, schermen, flow, rollen | [projectplan.md](../projectplan.md) |
| Vraagtypen (A/B/C) | [functioneel-ontwerp.md §5](../functioneel-ontwerp.md#5-de-drie-puzzeltypen) |
| Contentmodel | FO, zonder `Room` |
| Verhaal en ruimtes | bij DEC-002 nog open; later geschrapt (DEC-004) |
| Techniek | [technisch-ontwerp.md](../technisch-ontwerp.md) |

Concreet betekent dit (stand bij dit besluit; [DEC-003](DEC-003-spelverloop.md) en [DEC-005](DEC-005-individuele-spelers.md) hebben de "groepjes" later vervangen door individuele spelers en de overgang geautomatiseerd):

- Alle groepjes krijgen **dezelfde puzzel op hetzelfde moment**; de leerkracht bepaalt wanneer de volgende komt.
- Er is een **goedeantwoordscherm** met het aantal groepjes dat het goed had (SCR-17).
- Er is **geen open tekstvraag**; het "eigen antwoord"-scherm vervalt.
- Er is **geen sleutel-, deur- of ruimtevoortgang** in het datamodel.
- De **wachtkamer** blijft nodig: groepjes joinen voordat de leerkracht start.
- Er is één **puzzelset** per sessie, met een lineaire volgorde van puzzels.

## Gevolgen

**Wat simpeler wordt**

- Geen `Room`-tabel, geen vrijspelen van deuren, geen per-groep voortgang door ruimtes.
- De sessie heeft één gedeelde positie: welke puzzel is nu aan de beurt.
- De wireframes sluiten weer aan op de flow (start, code, sessie, wacht, goed, fout, goed antwoord, einde).

**Wat vervalt of moet worden herschreven**

- FO §2 (drie ruimtes) en de sleutel/deurfeedback uit FO §6 hebben geen basis meer in het datamodel. Zie T9.
- Het "eigen antwoord"-scherm uit het projectplan vervalt, omdat het FO geen open vragen kent.
- De vraag- en antwoordschermen uit de wireframes moeten opnieuw voor A, B en C.
- FO §8 (groepjes spelen in eigen tempo) is niet meer geldig.

**Wat nog open is**

- Wie bepaalt de overgang: de leerkracht met de hand, of automatisch als alle groepjes hebben geantwoord? (T4)
- Mag een groepje het opnieuw proberen voordat het antwoord wordt onthuld? (T4)
- Wat toont het eindscherm, als het "voor iedereen gelijk" is? (T4)
- Blijft het verhaal van de drie ruimtes als decor bestaan, of verdwijnt het? (T9)
- Blijven het voortgangsscherm en het resultatenoverzicht bestaan? (T4)

> **Update 2026-12-08:** al deze punten zijn beantwoord in [DEC-003](DEC-003-spelverloop.md) en [DEC-004](DEC-004-verhaal-schrappen.md). Ze staan hier als de stand op het moment van dit besluit.

## Bewijs

Deze verdeling is alleen correct als de documentatie elkaar niet tegenspreekt. Controle: `docs/projectplan.md`, `docs/functioneel-ontwerp.md` (banner), `docs/technisch-ontwerp.md` (domeinmodel) en `docs/spec/index.md` verwijzen alle naar DEC-002 en bevatten geen `Room`-entiteit meer.
