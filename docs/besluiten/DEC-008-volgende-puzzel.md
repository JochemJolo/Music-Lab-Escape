# DEC-008 — Na de onthulling bepaalt de leerkracht de volgende puzzel

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [DEC-003](DEC-003-spelverloop.md), [DEC-006](DEC-006-geforceerd-doorgaan.md), SPEC-004, SPEC-005
- **Vervangen door:** —

## Context

DEC-003 liet de sessie automatisch van vraag naar onthulling gaan zodra alle spelers hadden geantwoord. Daarmee was nog niet bepaald hoe lang de onthulling blijft staan en wie de volgende puzzel start. Zonder die regel kan de klas blijven hangen op het goed-/foutscherm.

## Besluit

**Decision:**

1. De overgang **vraag → onthulling** blijft automatisch: de laatste ingestuurde poging (of de knop "Doorgaan") triggert hem.
2. De onthulling blijft staan tot de leerkracht op **"Volgende"** drukt. Er is geen timer.
3. **"Volgende"** zet de sessie naar de volgende puzzel en fase `question`.
4. Na de onthulling van de **laatste** puzzel brengt **"Volgende"** de sessie naar `finished`; alle spelers zien dan het eindscherm met **"EINDE"**.
5. Spelers hebben geen knop om verder te gaan; alleen de leerkracht bestuurt dit.

## Gevolgen

- De sessie kent de fasen `question` → `revealed` → `question` → … → `finished`.
- Er zijn twee leerkrachtacties: **"Doorgaan"** (noodrem, alleen in `question`, DEC-006) en **"Volgende"** (alleen in `revealed`).
- De onthulling is een rustpunt: de leerkracht kan het goede antwoord uitleggen voordat de klas verder gaat.
- De flow blijft klassikaal; een speler kan de sessie niet versnellen.
- SPEC-004 dekt de overgang naar `revealed` en de statistiek; SPEC-005 dekt "Volgende" op de laatste puzzel en het eindscherm.

## Bewijs

Acceptatiecriteria in SPEC-004 (onthulling blijft staan, "Volgende" start de volgende puzzel) en SPEC-005 ("Volgende" na de laatste puzzel toont "EINDE"). Een test met twee puzzels en twee spelers.
