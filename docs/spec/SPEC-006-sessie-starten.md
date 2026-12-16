# SPEC-006 — Sessie starten als host

- **Status:** vastgesteld
- **Actor:** leerkracht (zonder account)
- **Schermen:** SCR-05, SCR-06
- **Eis in:** projectplan §1, [DEC-002](../besluiten/DEC-002-hybride-spelvorm.md), [DEC-010](../besluiten/DEC-010-deelname-regels.md), [DEC-011](../besluiten/DEC-011-seed-set-en-schaal.md), [DEC-012](../besluiten/DEC-012-geluid-door-leerkracht.md), [DEC-013](../besluiten/DEC-013-geen-account-nodig.md)
- **Gerelateerd:** SPEC-001, DEC-003, DEC-006, DEC-013

## Doel

De leerkracht maakt **zonder in te loggen** een sessie met de meegeleverde puzzelset, ziet de sessiecode en de binnengekomen spelers, kan een speler verwijderen en start het spel. De browser van de host houdt de sessie vast met een hostsleutel.

## Buiten scope

- Inloggen en accounts: **niet nodig** (DEC-013); SPEC-007 vervalt.
- Puzzels of media beheren: **uitgesteld** (DEC-011, SPEC-010).
- Voortgangs- of resultatenschermen (vervallen, DEC-003).
- Meerdere gelijktijdige sessies per leerkracht.

## Acceptatiecriteria

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | De hostroutes zijn zonder login bereikbaar; een niet-ingelogde bezoeker kan een sessie aanmaken en starten. | Feature-test |
| AC-2 | De leerkracht kiest de meegeleverde puzzelset en maakt daarmee één sessie aan; de sessie is niet aan een `User` gekoppeld, maar aan een hostsleutel (DEC-013). | Feature-test |
| AC-3 | De sessiecode is kort genoeg om over te typen, uniek onder actieve sessies en niet voorspelbaar op basis van het aantal sessies. | Feature-test + code-inspectie |
| AC-4 | Het sessiescherm toont de code groot, het aantal **actieve** spelers en de lijst met gebruikersnamen; dat blijft bruikbaar bij 30 of meer spelers (DEC-011). | Handmatige controle op SCR-06 |
| AC-5 | Een browser zonder de hostsleutel kan de sessie niet openen, wijzigen of besturen (403), ook niet als hij de sessiecode kent. | Feature-test |
| AC-6 | **Start spel** is beschikbaar zodra er minstens één actieve speler is en de sessie nog niet gestart is. | Feature-test |
| AC-7 | Bij start gaat de sessie naar `playing`, wijst de eerste puzzel van de set aan en zet de fase op `question`. | Feature-test |
| AC-8 | Na de start kan dezelfde sessie niet nog eens gestart worden; de knop verdwijnt en de server weigert een tweede start. | Feature-test |
| AC-9 | De leerkracht kan een speler verwijderen, ook tijdens het spel; na bevestiging verdwijnt de speler uit de lijst, telt hij niet meer mee in de statistiek en werkt zijn token niet meer (DEC-010). | Feature-test + handmatige controle |
| AC-10 | Een speler die na de start wil joinen, wordt geweigerd met een Nederlandse melding; late join bestaat niet (DEC-010). | Feature-test |
| AC-11 | Een puzzelset zonder puzzels kan niet worden gestart; de leerkracht ziet een Nederlandse melding. | Feature-test |
| AC-12 | Tijdens een type A-puzzel ziet de leerkracht **"Speel geluid"** en kan hij het fragment (opnieuw) starten; het spelersscherm heeft die knop niet (DEC-012). | Feature-test + handmatige controle op SCR-06 |
| AC-13 | De hostsleutel staat niet in de pagina-props, niet in een spelersroute en niet in de URL; hij zit alleen in een `HttpOnly`-cookie op het pad `/host`. | Feature-test + code-inspectie |
| AC-14 | Een gast-host krijgt de meegeleverde seed-set en geen andere puzzels; er is in v1 geen puzzelbeheer. | Feature-test |
| AC-15 | Sessies aanmaken is rate-limited; te veel aanvragen vanaf hetzelfde adres worden tijdelijk geweigerd. | Feature-test |
| AC-16 | Na herladen van het sessiescherm bestuurt dezelfde host dezelfde sessie via de cookie; er ontstaat geen tweede sessie. | Feature-test |

## Randgevallen

- **Geen spelers:** starten is niet mogelijk; de knop is uitgeschakeld met uitleg.
- **Laatste speler verwijderd vóór de start:** starten kan niet meer; het scherm legt uit dat er minstens één speler nodig is.
- **Speler verwijderen tijdens de vraag:** als daarmee iedereen heeft geantwoord, gaat de sessie naar de onthulling (SPEC-004).
- **Code botst:** de server genereert opnieuw tot de code uniek is.
- **Puzzelset ontbreekt of is leeg:** de sessie kan niet starten en toont een melding.
- **Dubbelklik op Start:** de tweede request wordt geweigerd; de sessie start één keer.
- **Host kwijt zijn cookie** (browsergegevens gewist of browser gesloten): de sessie kan niet meer bestuurd worden; de leerkracht start een nieuwe sessie (DEC-013).
- **Sessiecode bekend, hostsleutel niet:** elke hostactie geeft 403; de code is om mee te doen, niet om te besturen.
- **Te veel sessies achter elkaar:** de rate limit weigert tijdelijk met een Nederlandse melding.

## Ontwerp

- [SCR-05, SCR-06](../ontwerp/README.md#schermregister)
- [TO §3 Rollen en autorisatie](../technisch-ontwerp.md#3-rollen-en-autorisatie)
- [TO §4 Routes](../technisch-ontwerp.md#4-routes-concept)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)
- [DEC-013](../besluiten/DEC-013-geen-account-nodig.md)

## Implementatie (2026-12-09)

- Routes: `GET /host/sessions/create`, `POST /host/sessions` (rate-limited), `GET /host/sessions/{session}`, `POST /host/sessions/{session}/start`, `GET /host/sessions/{session}/audio` en `DELETE /host/sessions/{session}/players/{player}`.
- De hostroutes staan niet achter de auth-middleware. Elke sessieroute controleert de hostsleutel via `EnsureHostSession`; zonder de juiste sleutel volgt 403.
- De hostsleutel staat alleen in de `HttpOnly`-cookie `host_token` op pad `/host`, `SameSite=Lax` en in productie `Secure`. De database bewaart alleen de hash. De sleutel komt niet in props of URL's.
- Domein: `PuzzleSet`, `Puzzle`, `PuzzleOption` en `PuzzleFragment`; `GameSession` kreeg `puzzle_set_id` en `current_puzzle_id`. Starten is één atomaire update, zodat een dubbelklik de sessie niet twee keer start.
- Seed: [DEC-014](../besluiten/DEC-014-placeholder-seed.md) legt de tijdelijke testset vast. De seed bevat nu een A-, B- en C-puzzel. Type A gebruikt `trompet.mp3`; de vier C-fragmenten gebruiken `drum.mp3`, `trompet.mp3`, `viool.mp3` en `dwarsfluit.mp3` (in een andere volgorde dan de instrumenten, SPEC-002 AC-17). `placeholder-tone.wav` blijft alleen voor factories en tests. Alle audio staat in `resources/audio/`; type A-audio is alleen via de hostroute bereikbaar (DEC-012), type C-fragmenten via de spelersroute.
- Spelers verwijderen is zacht (`removed_at`); een verwijderde speler telt niet mee en zijn deelname-token werkt niet meer.
- Tests: `tests/Feature/HostSessionTest.php`.
- Live bijwerken van de spelerslijst is nog niet gebouwd; het sessiescherm heeft een knop **"Vernieuwen"**. De keuze polling/broadcasting staat open in [T3](../map/T3-realtime-sessiestate.md) en is hier niet stilzwijgend ingevuld.

## Open punten

- Theming en bewaartermijn: [T6](../map/T6-theming-multi-school.md), [T7](../map/T7-privacy-toegankelijkheid.md).
- Geen accountherstel: wie de hostsleutel kwijt is, start een nieuwe sessie. Een herstelmechanisme is een nieuw besluit.
