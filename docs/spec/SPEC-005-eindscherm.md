# SPEC-005 — Eindscherm met "EINDE"

- **Status:** vastgesteld
- **Actor:** speler + leerkracht
- **Schermen:** SCR-14
- **Eis in:** [DEC-003](../besluiten/DEC-003-spelverloop.md), [DEC-008](../besluiten/DEC-008-volgende-puzzel.md)
- **Gerelateerd:** SPEC-004

## Doel

Na de onthulling van de laatste puzzel brengt de leerkracht de sessie naar het einde. Iedereen ziet hetzelfde, minimale eindscherm: **"EINDE"**.

## Buiten scope

- Tijd, score, aantal pogingen, felicitatie of ranglijst.
- Resultaten per speler bewaren of exporteren.
- Opnieuw spelen in dezelfde sessie.

## Acceptatiecriteria

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | Na de onthulling van de laatste puzzel brengt **"Volgende"** de sessie naar `finished`. | Feature-test |
| AC-2 | Alle spelers én de leerkracht zien daarna hetzelfde eindscherm met exact de tekst **"EINDE"**. | Feature-test op de props + handmatige controle |
| AC-3 | Het eindscherm toont geen tijd, score, aantal pogingen of felicitatie. | Handmatige controle op SCR-14 |
| AC-4 | Na `finished` worden antwoorden geweigerd; niemand kan terug naar een puzzel. | Feature-test |
| AC-5 | Herladen van het spelersscherm of het leerkrachtenscherm blijft op "EINDE". | Feature-test |
| AC-6 | De sessie kan niet nog een keer gestart worden. | Feature-test |

## Randgevallen

- **Speler herlaadt vlak na de laatste "Volgende":** ziet "EINDE".
- **Leerkracht sluit het scherm:** de sessie blijft `finished`; bij terugkomst is het eindscherm er nog.
- **Speler komt laat binnen:** joinen na de start wordt geweigerd (DEC-010); in `finished` geldt hetzelfde.

## Ontwerp

- [SCR-14](../ontwerp/README.md#schermregister)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)

## Implementatie (2026-12-10)

- `GameFlowService::next()` zet na de onthulling van de laatste puzzel de sessie op `status = finished` met `finished_at`. Dat bestond al voor SPEC-004; SPEC-005 maakt het eindscherm zichtbaar.
- `GET /play/result` (`ResultController`) toont het gedeelde Inertia-scherm `finished` met alleen de tekst **"EINDE"**. Een speler zonder deelname gaat naar `/join`; buiten de `finished`-fase gaat hij terug naar `/play`.
- `GET /play` en `/play/wait` sturen in een `finished`-sessie door naar `/play/result`, zodat herladen altijd op het eindscherm uitkomt.
- Het hostscherm `GET /host/sessions/{session}` geeft in `finished` hetzelfde component `finished` terug; spelers en leerkracht zien dus exact hetzelfde scherm.
- Antwoorden blijven geweigerd (`PuzzleAnswerService` checkt `finished` eerst) en een nieuwe start wordt geweigerd (`HostSessionService::start` accepteert alleen `waiting`).
- `HostSessionController::next()` stuurt na **Volgende** altijd expliciet naar `host.sessions.show` (commit `850f535`), ook als de `Referer` ontbreekt of verouderd is. Na de laatste puzzel toont dat scherm direct het eindscherm `finished`.
- Sinds 2026-12-15 gebruikt `finished` bewust geen `AppLayout`: het scherm heeft geen navigatie, geen Laravel-logo en geen starterkit-links. De appnaam is `Music Lab` en de favicons zijn neutrale muziekiconen. Daarmee blijft het eindscherm bij AC-2 en AC-3.
- Tests: `tests/Feature/FinishedTest.php`.

## Open punten

- Bewaartermijn van de sessie na `finished`: [T7](../map/T7-privacy-toegankelijkheid.md).
