# SPEC-003 — Antwoord insturen en wachten

- **Status:** vastgesteld
- **Actor:** speler
- **Schermen:** SCR-10
- **Eis in:** [DEC-003](../besluiten/DEC-003-spelverloop.md), [DEC-005](../besluiten/DEC-005-individuele-spelers.md)
- **Gerelateerd:** SPEC-002, SPEC-004, DEC-006

## Doel

De speler stuurt precies één antwoord in voor de puzzel van dit moment en ziet daarna een wachtscherm. Het antwoord staat daarna vast; de uitslag komt pas bij de onthulling.

## Buiten scope

- De onthulling en de klasstatistiek (SPEC-004).
- Opnieuw proberen: dat bestaat niet (DEC-003).
- Score of tijd.

## Acceptatiecriteria

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | Een antwoord wordt alleen geaccepteerd als de sessie in de fase `question` is en de puzzel de huidige sessiepositie is. | Feature-test |
| AC-2 | Een speler kan per puzzel **maximaal één** poging opslaan; een tweede inzending wordt geweigerd zonder de eerste te wijzigen. | Feature-test |
| AC-3 | Na de onthulling (`revealed`) wordt een inzending geweigerd, ook als de speler nog geen poging had. | Feature-test |
| AC-4 | De server beoordeelt het antwoord; de client bepaalt `is_correct` niet en ontvangt het juiste antwoord niet in de response. | Feature-test op de response |
| AC-5 | De response bevestigt alleen dat de poging is opgeslagen; de uitslag volgt bij de onthulling. | Feature-test |
| AC-6 | Na een geslaagde inzending toont het wachtscherm het gekozen antwoord en een laadindicator. | Handmatige controle op SCR-10 |
| AC-7 | Na herladen blijft de speler op het wachtscherm en kan hij niet opnieuw insturen. | Feature-test |
| AC-8 | Een onvolledig of ongeldig antwoord (verkeerd type, ontbrekende paren bij C) wordt geweigerd met een Nederlandse melding. | Feature-test per type |
| AC-9 | De unieke combinatie (`player_id`, `puzzle_id`) is in de database afgedwongen, niet alleen in de controller. | Migratie + feature-test |

## Randgevallen

- **Dubbelklik of directe klik bij A:** de eerste inzending telt; de tweede faalt op de unieke combinatie.
- **Net te laat, terwijl de laatste speler de onthulling triggert:** de inzending wordt geweigerd; de speler ziet de onthulling zonder eigen poging.
- **Sessie verlopen of verwijderd:** de inzending wordt geweigerd met een melding.
- **Speler hoort niet bij de sessie:** 403, geen poging.
- **Geforceerd doorgaan (DEC-006):** alle latere inzendingen worden geweigerd.

## Ontwerp

- [SCR-10](../ontwerp/README.md#schermregister)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)

## Implementatie (2026-12-09)

- Type A is gebouwd samen met SPEC-002: `POST /play/answer` slaat één `Attempt` op (`player_id`, `puzzle_id`, `answer`, `is_correct`), beoordeelt server-side en stuurt door naar `/play/wait`.
- `AnswerNotAllowedException` weigert een antwoord als het spel niet loopt, de onthulling al begonnen is, de puzzel niet de huidige is of de speler al antwoordde. De controller toont die melding als Nederlandse validatiefout.
- De unieke index op (`player_id`, `puzzle_id`) is in de migratie afgedwongen; een gelijktijdige tweede inzending wordt daarop afgewezen (AC-2, AC-9).
- Het wachtscherm `resources/js/pages/play/wait.tsx` (SCR-10) toont het gekozen antwoord en een laadindicator, nooit `is_correct` (AC-5, AC-6).
- Herladen van `/play` na een poging brengt de speler terug naar het wachtscherm (AC-7).
- De onthulling en de klasstatistiek zijn met SPEC-004 gebouwd: in `revealed` toont `GET /play` het scherm `play/reveal` met het juiste antwoord en, indien aanwezig, de eigen poging.
- Sinds 2026-12-12 zijn ook de payloads voor type B en C gedekt. De request heeft altijd de wrapper `answer`: B en A sturen `{ answer: { option_id } }`, C stuurt `{ answer: { pairs: [{ fragment_id, option_id }, …] } }` met vier paren. `SubmitAnswerRequest` controleert de structuur; `PuzzleAnswerService` controleert of de paren bij de huidige puzzel passen en of elk fragment en instrument maar één keer voorkomt. Een onvolledig of dubbel paar wordt met een Nederlandse melding geweigerd (AC-8). In de database staat onder `Attempt.answer` alleen de antwoordvorm zonder wrapper: `{ option_id }` of `{ pairs: [...] }`.
- Tests: `tests/Feature/PlayPuzzleTest.php`, `tests/Feature/TypeBTest.php`, `tests/Feature/TypeCTest.php` en `tests/Feature/RevealTest.php`.

## Open punten

Geen. Voor type A staat het antwoord direct vast; wijzigen vóór de onthulling is bewust niet toegestaan. B en C hebben een expliciete **Klaar**-knop (DEC-009).
