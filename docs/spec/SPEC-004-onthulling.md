# SPEC-004 — Automatische onthulling, geforceerd doorgaan en klassestatistiek

- **Status:** vastgesteld
- **Actor:** speler + leerkracht
- **Schermen:** SCR-11, SCR-12, SCR-17
- **Eis in:** [DEC-003](../besluiten/DEC-003-spelverloop.md), [DEC-006](../besluiten/DEC-006-geforceerd-doorgaan.md), [DEC-008](../besluiten/DEC-008-volgende-puzzel.md), [DEC-010](../besluiten/DEC-010-deelname-regels.md)
- **Gerelateerd:** SPEC-003, SPEC-005

## Doel

Zodra iedereen heeft geantwoord (of de leerkracht forceert), ziet de klas de onthulling met het juiste antwoord. De leerkracht ziet hoeveel spelers het goed hadden en start daarna de volgende puzzel.

## Buiten scope

- Het insturen van het antwoord zelf (SPEC-003).
- Het eindscherm na de laatste puzzel (SPEC-005).
- Tijd, score of een ranglijst.

## Acceptatiecriteria

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | Zodra de laatste **actieve** speler van de sessie een poging opslaat, gaat de sessie van `question` naar `revealed`. | Feature-test met twee spelers |
| AC-2 | Twee spelers die vrijwel tegelijk als laatste insturen, veroorzaken precies één overgang; de beurt gaat niet dubbel verder. | Feature-test / transactietest |
| AC-3 | In `revealed` ziet elke speler zijn eigen resultaat (goed of fout) én het juiste antwoord. | Feature-test op de props + handmatige controle op SCR-11/12 |
| AC-4 | Het juiste antwoord wordt pas in `revealed` naar de client gestuurd, niet in `question`. | Feature-test op de response |
| AC-5 | De leerkracht ziet in `revealed` hoeveel spelers het goed hadden, hoeveel **actieve** spelers er zijn, en dat niet-beantwoorde spelers als niet goed tellen; verwijderde spelers tellen niet mee (DEC-010). | Feature-test + handmatige controle op SCR-17 |
| AC-6 | De knop **"Doorgaan"** is alleen zichtbaar in `question` en alleen zolang niet alle actieve spelers hebben geantwoord. | Feature-test + handmatige controle |
| AC-7 | **"Doorgaan"** zet de sessie naar `revealed`; spelers zonder poging zien de onthulling zonder eigen resultaat en tellen als niet goed. | Feature-test |
| AC-8 | Na `revealed` worden nieuwe inzendingen geweigerd, ook van spelers zonder poging. | Feature-test |
| AC-9 | In `revealed` ziet de leerkracht **"Volgende"**; die start de volgende puzzel, zet de fase op `question` en geeft alle spelers de nieuwe puzzel. | Feature-test |
| AC-10 | Een speler die tijdens `revealed` herlaadt, ziet de onthulling en niet opnieuw de vraag. | Feature-test |
| AC-11 | Een speler die de volgende puzzel al ziet, kan geen poging meer doen op de vorige. | Feature-test |

## Randgevallen

- **Laatste speler sluit zijn scherm vóór het antwoord:** de leerkracht gebruikt "Doorgaan".
- **Speler wordt verwijderd terwijl hij nog niet had geantwoord:** de sessie telt hem niet meer mee; als daarmee iedereen heeft geantwoord, gaat de sessie naar `revealed` (DEC-010).
- **Late inzending precies tijdens de overgang:** de transactie bepaalt de uitkomst; de inzending wordt of meegeteld of geweigerd, nooit half opgeslagen.
- **Dubbelklik op "Volgende":** de sessie gaat maar één puzzel verder.
- **Leerkracht herlaadt:** de sessie blijft in dezelfde fase; de knoppen kloppen opnieuw.
- **Nul spelers:** de sessie kan niet in `question` staan (SPEC-006).

## Ontwerp

- [SCR-11, SCR-12, SCR-17](../ontwerp/README.md#schermregister)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)
- [TO §4 Routes](../technisch-ontwerp.md#4-routes-concept)

## Implementatie (2026-12-09)

- `GameFlowService` bezit alle fase-overgangen. `reveal()` is een voorwaardelijke update (`status = playing` én `phase = question`) en dus idempotent; `revealIfComplete()` telt de actieve spelers en hun pogingen en onthult zodra iedereen heeft geantwoord. `next()` neemt een rijlock en zet de sessie naar de volgende puzzel of, na de laatste, naar `finished`.
- `PuzzleAnswerService` doet de inzending en de volledigheidcheck in één transactie met een rijlock op de sessie. Twee laatste inzendingen leveren daardoor precies één overgang op; een inzending die na de overgang binnenkomt, wordt geweigerd (AC-1, AC-2, AC-8).
- `GET /play` toont in `revealed` het scherm `resources/js/pages/play/reveal.tsx` (SCR-11/12): de eigen keuze, goed of fout en het juiste antwoord. Wie niet antwoordde, ziet "Je hebt niet geantwoord." zonder eigen resultaat (AC-3, AC-7, AC-10).
- Sinds 2026-12-12 tonen het spelersscherm en het hostscherm bij type C de vier juiste koppelingen (`correctPairs`) en, op het spelersscherm, de eigen koppelingen (`chosenPairs`) in plaats van één label. De beoordeling en de klasstatistiek blijven gelijk.
- `HostSessionController@show` geeft `correctAnswer` en `statistics` pas in `revealed`. De statistiek telt alleen actieve spelers en niet-beantwoord telt als niet goed; `canForce` is alleen waar in `question` zolang niet iedereen heeft geantwoord (AC-4, AC-5, AC-6).
- De hostroutes `POST /host/sessions/{session}/reveal` (**Doorgaan**) en `POST /host/sessions/{session}/next` (**Volgende**) zijn gebouwd; `HostPlayerController` herhaalt na het verwijderen van een speler de volledigheidcheck (DEC-010).
- `next()` op de laatste puzzel zet de sessie op `finished`; het eindscherm zelf is SPEC-005.
- Tests: `tests/Feature/RevealTest.php` en `tests/Feature/TypeCTest.php`. De antwoordtests in `PlayPuzzleTest` gebruiken nu twee spelers, zodat de vraagfase open blijft tot de laatste poging.

## Open punten

Geen; DEC-003, DEC-006 en DEC-008 dekken de flow.
