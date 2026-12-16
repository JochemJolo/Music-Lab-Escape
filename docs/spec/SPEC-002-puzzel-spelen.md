# SPEC-002 — Puzzel spelen (type A, B, C)

- **Status:** vastgesteld
- **Actor:** speler + leerkracht
- **Schermen:** SCR-06, SCR-07, SCR-08, SCR-09
- **Eis in:** FO §5, [DEC-007](../besluiten/DEC-007-puzzeltype-c.md), [DEC-009](../besluiten/DEC-009-puzzel-a-direct.md), [DEC-012](../besluiten/DEC-012-geluid-door-leerkracht.md)
- **Gerelateerd:** DEC-003, SPEC-003, SPEC-006

## Doel

De speler lost de puzzel van dit moment op met een aanwijsbare interactie: klikken bij A, slepen of tikken bij B, vier fragmenten koppelen bij C. Het geluid van type A bedient de leerkracht; de speler ziet nooit het juiste antwoord voordat de onthulling komt.

## Buiten scope

- Beoordelen en feedback (SPEC-003/004).
- Puzzels maken of beheren (SPEC-010).
- Score, tijd of ranglijst.
- Open tekstvragen.

## Acceptatiecriteria

### Algemeen

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | De server levert alleen de puzzel van de huidige sessiepositie; een speler kan geen andere puzzel opvragen. | Feature-test |
| AC-2 | Het juiste antwoord (`is_correct`, `correct_option_id`) zit **niet** in de props vóór de onthulling. | Feature-test op de response |
| AC-3 | Bij B en C kan de speler zijn keuze wijzigen tot de bevestiging; bij A is de klik op een afbeelding direct het antwoord (DEC-009). | Feature-test / handmatige controle |
| AC-4 | Alle tekst is minimaal 18 px, antwoorden en knoppen minimaal 24 px; kleur is nooit het enige signaal. | Handmatige controle tegen [ontwerprichtlijnen](../ontwerp/README.md#ontwerprichtlijnen) |

### Type A — welk instrument hoor je?

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-5 | De speler ziet 2 tot 4 instrumentafbeeldingen; het spelersscherm heeft **geen** afspeelknop en de props bevatten **geen** audiobestand of pad voor type A (DEC-012). | Feature-test op de props + handmatige controle op SCR-07 |
| AC-6 | Precies één afbeelding is de juiste; de andere zijn fout. | Feature-test met de beoordeling |
| AC-7 | Een klik op een afbeelding stuurt **direct** het antwoord in; er is geen **Klaar**-knop op SCR-07. | Feature-test + handmatige controle |
| AC-8 | Alleen de leerkracht van de sessie kan de audio van de huidige type A-puzzel opvragen en opnieuw afspelen; een speler of bezoeker krijgt 403 (DEC-012). | Feature-test + handmatige controle op SCR-06 |

### Type B — welke soort is dit?

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-9 | De speler ziet één instrument en meerdere soortvakken; hij kan het instrument naar een vak slepen of eerst het instrument en dan het vak aantikken. | Handmatige controle op SCR-08 |
| AC-10 | Precies één soortvak is juist; een instrument kan maar in één vak tegelijk staan. | Feature-test |
| AC-11 | Zonder gekozen vak is **Klaar** niet beschikbaar. | Feature-test / handmatige controle |

### Type C — 4 fragmenten aan 4 instrumenten

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-12 | De puzzel heeft precies 4 fragmenten en 4 instrumenten; elk fragment heeft een eigen afspeelknop. | Feature-test op de data |
| AC-13 | Elk fragment kan aan maximaal één instrument worden gekoppeld; een instrument kan maximaal één fragment krijgen. | Feature-test |
| AC-14 | **Klaar** is pas beschikbaar als alle 4 fragmenten zijn geplaatst. | Feature-test / handmatige controle |
| AC-15 | Het antwoord bestaat uit 4 `fragment_id` → `option_id`-paren. | Feature-test op de payload |
| AC-16 | Minder dan 4 van 4 paren goed is **fout** (de test gebruikt 2 van 4 goed, twee paren verwisseld); alleen 4 van 4 goed is goed. Bij een permutatie kan 3 van 4 goed niet voorkomen. | Unit-test op de beoordeling |
| AC-17 | De volgorde van de fragmenten en instrumenten op het scherm verraadt de koppeling niet. | Handmatige controle met een vaste set |

## Randgevallen

- **Fout gesleept:** het fragment gaat terug naar zijn plek of blijft niet aan een verkeerd instrument hangen; de speler kan opnieuw proberen vóór **Klaar**.
- **Misklik bij A:** de klik is het antwoord en dus definitief; de speler ziet daarna het wachtscherm (DEC-009).
- **Geluid start niet bij de leerkracht:** de afspeelknop blijft zichtbaar en opnieuw proberen is toegestaan; de klas wacht intussen. Er is geen automatische start.
- **Speler opent de host-audioroute:** 403, de audio blijft alleen voor de leerkracht (DEC-012).
- **Dubbel tikken op Klaar (B/C):** er ontstaat hooguit één poging (SPEC-003).
- **Puzzel zonder geldige data** (bijv. C met 3 paren): de server weigert de sessie te starten; dit is een datafout, geen spelersfout.

## Ontwerp

- [SCR-06, SCR-07/08/09](../ontwerp/README.md#schermregister)
- [TO §4 Routes](../technisch-ontwerp.md#4-routes-concept)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)
- [DEC-007](../besluiten/DEC-007-puzzeltype-c.md), [DEC-012](../besluiten/DEC-012-geluid-door-leerkracht.md)

## Implementatie (2026-12-09)

### Type A

- Routes: `GET /play` toont alleen de puzzel van de huidige sessiepositie; `POST /play/answer` bewaart één poging. Een speler zonder deelname krijgt bij het antwoorden 403; op `/play` gaat hij terug naar `/join`.
- Server: `PuzzleController` bepaalt de huidige puzzel en fase; `PuzzleAnswerService` beoordeelt en bewaart het antwoord. De props bevatten geen `is_correct`, geen audio- of afbeeldingspad en geen `audioUrl` (AC-2, AC-5).
- Scherm: `resources/js/pages/play/puzzle.tsx` (SCR-07). Elke optie is een grote knop; één klik verstuurt direct, zonder **Klaar** (AC-7, DEC-009).
- De onthulling van type A staat in `resources/js/pages/play/reveal.tsx` en is met SPEC-004 gebouwd (SCR-11/12).
- De placeholder-seed (DEC-014) heeft nog geen instrumentafbeeldingen. Het scherm toont daarom de labels van de opties; zodra echte afbeeldingen in de seed staan, moet dit scherm ze tonen. Dat is een inhoudelijk gat, geen open besluit.
- Hostaudio en de 403 voor spelers waren al gedekt in SPEC-006; de audiotests staan in `HostSessionTest` (AC-8).
- Tests: `tests/Feature/PlayPuzzleTest.php` en `tests/Feature/RevealTest.php`.

### Type B en C (2026-12-12)

- **Type B:** de opties zijn de soortvakken (één met `is_correct`); in de placeholder staat de instrumentnaam in `question`. `play/puzzle.tsx` toont een sleepbaar instrumentblok en grote vakken. Tikken of slepen kiest één vak; **Klaar** verstuurt `{ answer: { option_id } }`. Zonder gekozen vak is **Klaar** uitgeschakeld (AC-9, AC-10, AC-11).
- **Type C:** vier instrumenten (`PuzzleOption`) en vier fragmenten (`PuzzleFragment`). De speler kiest een fragment en dan een instrument, of sleept; elk fragment en elk instrument kan maar één keer. **Klaar** kan pas als alle vier zijn geplaatst en verstuurt `{ answer: { pairs: [{ fragment_id, option_id }, …] } }` (AC-12 t/m AC-15). De wrapper `answer` hoort bij de request; `Attempt.answer` bewaart daarna alleen `pairs`.
- `PuzzleAnswerService` beoordeelt per type. Type C is alleen goed bij 4 van 4; omdat de koppelingen een permutatie zijn, is een fout altijd minimaal twee paren fout en kan een 3-van-4-uitkomst niet voorkomen. De test voor AC-16 gebruikt daarom 2 van 4 goed (twee paren verwisseld) als fout voorbeeld; er is geen deelscore.
- `GET /play/fragments/{fragment}/audio` streamt alleen een fragment van de huidige type C-puzzel, voor een deelnemende speler in de vraagfase. Type A-audio blijft host-only (DEC-012).
- Het wachtscherm en de onthulling tonen bij C de vier koppelingen (`chosenPairs` en `correctPairs`); bij A en B blijft dat het gekozen respectievelijk juiste label.
- `HostSessionService::start` controleert de hele set en weigert onvolledige puzzeldata (bijvoorbeeld C met drie fragmenten) met een Nederlandse melding.
- De placeholder-seed (DEC-014) is uitgebreid met een B- en een C-puzzel. Sinds 2026-12-15 gebruiken type A en de vier C-fragmenten de aangeleverde instrumentgeluiden (`trompet.mp3`, `viool.mp3`, `dwarsfluit.mp3`, `drum.mp3`); de fragmentvolgorde wijkt af van de instrumentvolgorde (AC-17). Er zijn nog geen instrumentafbeeldingen; dat is een inhoudelijk gat, geen open besluit.
- Tests: `tests/Feature/TypeBTest.php`, `tests/Feature/TypeCTest.php` en de startvalidatie in `HostSessionTest`.

## Open punten

- Aantal soortvakken bij B en de exacte feedback bij een foute drop zijn inhoud/ontwerp, geen schema.
- Geluid van type A is host-only; type C houdt eigen afspeelknoppen per fragment (DEC-012).
