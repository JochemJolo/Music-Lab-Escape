# Handoff — Music Lab Escape Room

> **Opgesteld:** 2026-12-12 · **Branch:** `main` · **Laatste codecommit:** SPEC-002 type B/C (`25bee76`, gemerged in `5b2a67a`)
> **Voor:** een sessie met verse context. Lees dit bestand eerst, daarna `AGENTS.md`.
> **Status van de repo:** **SPEC-001, SPEC-006, SPEC-002 (type A, B en C), SPEC-003, SPEC-004 en SPEC-005 zijn gebouwd.** De type B/C-code staat in `25bee76`, de docs in `9f188d4`; PR [#1](https://github.com/JochemJolo/Music-Lab-Escape/pull/1) is gemerged in `5b2a67a` op `main` en de branch is verwijderd. Alle checks zijn groen, inclusief `npm run build`. De functionele eerste slice is compleet; hierna volgen handmatige controle, echte content en de realtime-keuze (T3).

## 1. Waar het project staat

- `music-Lab/` is een Laravel 13 + Inertia 3 + React 19 + TypeScript + Tailwind 4-starterkit met Fortify. De auth-pagina's zijn **optioneel**; het spel start zonder login (DEC-013).
- **Het speldomein is begonnen:** naast `GameSession` en `Player` bestaan nu `PuzzleSet`, `Puzzle`, `PuzzleOption` en `PuzzleFragment`, met migraties, factories, een seed en feature-tests.
- Een gast-host kan een sessie maken, de code en spelers zien, een speler verwijderen, het spel starten, het type A-geluid afspelen, geforceerd doorgaan en de volgende puzzel starten. Spelers kunnen joinen, wachten, een puzzel van type A, B of C spelen, precies één antwoord insturen, de onthulling met hun eigen resultaat bekijken en na de laatste puzzel het eindscherm **"EINDE"** zien.
- De documentatie in `docs/` is de onderhoudbare bron; `Before the start/` is historisch en wordt niet bewerkt.
- **Lokaal op andere apparaten (sinds 2026-12-15):** `composer dev` luistert op alle netwerkinterfaces (Laravel op poort 8000, Vite op poort 5173 met HMR naar het LAN-IP). Open op tablets of telefoons in hetzelfde netwerk `http://<LAN-IP>:8000`; overschrijf het HMR-adres desnoods met `VITE_DEV_HOST`. Let op: Windows Firewall moet `php.exe` wel toestaan — de Herd-lite-regel blokkeert inkomend verkeer op het Public-profiel.

## 2. Wat vaststaat

| Besluit | Inhoud |
| --- | --- |
| [DEC-002](besluiten/DEC-002-hybride-spelvorm.md) | Spelvorm en schermen uit het projectplan; vraagtypen (A/B/C) en contentmodel uit het FO, **zonder `Room`** |
| [DEC-003](besluiten/DEC-003-spelverloop.md) | Automatisch verder zodra **alle spelers** hebben geantwoord; dan de onthulling; één poging; eindscherm **"EINDE"** |
| [DEC-004](besluiten/DEC-004-verhaal-schrappen.md) | Verhaal, drie ruimtes, sleutels en deuren **vervallen** |
| [DEC-005](besluiten/DEC-005-individuele-spelers.md) | **Spelers zijn individuen** met alleen een gebruikersnaam, geen account; uniek per sessie |
| [DEC-006](besluiten/DEC-006-geforceerd-doorgaan.md) | De leerkracht kan met **"Doorgaan"** forceren; niet-beantwoord telt als niet goed |
| [DEC-007](besluiten/DEC-007-puzzeltype-c.md) | Type C: **4 fragmenten, 4 instrumenten, alles goed**; aparte `PuzzleFragment`-tabel |
| [DEC-008](besluiten/DEC-008-volgende-puzzel.md) | De onthulling blijft staan tot de leerkracht **"Volgende"** drukt; die start de volgende puzzel of het eindscherm |
| [DEC-009](besluiten/DEC-009-puzzel-a-direct.md) | Puzzel A: één klik is direct het antwoord, geen "Klaar"; B en C hebben een bevestiging |
| [DEC-010](besluiten/DEC-010-deelname-regels.md) | Geen late join; de leerkracht **kan een speler verwijderen**, ook tijdens het spel |
| [DEC-011](besluiten/DEC-011-seed-set-en-schaal.md) | Eerste versie: **vaste seed-set**, geen puzzelbeheer/uploads; **minstens 30 spelers** per sessie |
| [DEC-012](besluiten/DEC-012-geluid-door-leerkracht.md) | Geluid bij puzzel A speelt **alleen de leerkracht** af, via een host-only route; spelers krijgen geen audiobestand |
| [DEC-013](besluiten/DEC-013-geen-account-nodig.md) | Een sessie starten kan **zonder account**; de host bestuurt zijn sessie met een hostsleutel |
| [DEC-014](besluiten/DEC-014-placeholder-seed.md) | Tijdelijke, duidelijk gemarkeerde testset met een vraag van elk type (A, B en C) |
| [DEC-001](besluiten/DEC-001-documentautoriteit.md) | Afgewezen (FO in alles leidend) |

Kort: een klassikale muziekquiz. Elke speler ziet dezelfde puzzel van type A, B of C, stuurt één antwoord in, en zodra de laatste dat doet (of de leerkracht forceert) volgt de onthulling. De leerkracht drukt daarna op "Volgende". Na de laatste puzzel staat er "EINDE".

## 3. Datamodel in één blik

```text
GameSession 1──* Player
GameSession 1──1 PuzzleSet
GameSession 1──1 Puzzle          (current_puzzle_id)
PuzzleSet 1──* Puzzle
Puzzle 1──* PuzzleOption         (A/B: antwoordopties; C: 4 instrumenten)
Puzzle 1──* PuzzleFragment       (alleen C: 4 audiofragmenten)
Player 1──* Attempt              (één per speler per puzzel, SPEC-003)
Puzzle 1──* Attempt
```

Gebouwd:

- `GameSession` (tabel `game_sessions`, omdat `sessions` al de PHP-sessies is): `code`, `status` (`waiting`/`playing`/`finished`), `phase` (`question`/`revealed`), `puzzle_set_id`, `current_puzzle_id`, `host_token_hash`, `started_at`, `finished_at`.
- `Player`: `game_session_id`, `name`, `name_key` (kleine letters voor unieke namen), `token_hash`, `joined_at`, `removed_at`. Het deelname-token zelf staat alleen in de PHP-sessie van de speler.
- `PuzzleSet`, `Puzzle` (type A/B/C, vraag, audio- en afbeeldingspad, positie), `PuzzleOption` (label, afbeelding, `is_correct`, positie), `PuzzleFragment` (audio, `correct_option_id`, positie) en `Attempt` (speler, puzzel, antwoord-JSON, `is_correct`). De unieke index op (`player_id`, `puzzle_id`) dwingt één poging af.
- `Player` heeft `removed_at` voor zacht verwijderen (DEC-010). `GameSession` heeft een `host_token_hash` en geen `user_id` (DEC-013). Geen `Room`, geen sleutels, geen deuren.

## 4. Wat de vorige sessies hebben gedaan

1. Vier warehouse-repo's opgehaald op de commits uit `repos.lock` en zes skills geïnstalleerd in `.opencode/skills/`.
2. `AGENTS.md` geschreven met routine, checks en grenzen.
3. `docs/` opgezet: projectplan, FO, TO, glossary, besluitenregister, bevindingenregister, ontwerpregister, spec-index, MAP met T1–T10 en bronnenoverzicht.
4. Baseline gerepareerd: PHPStan crashte op de 128M-limiet (nu `--memory-limit=512M` in `composer.json`) en vijf frontend-bestanden waren niet geformatteerd.
5. DEC-002 t/m DEC-013 vastgelegd; alle documentatie daarop aangepast.
6. Alle specs vastgesteld: SPEC-001 t/m SPEC-006, SPEC-007 **vervallen** (geen login nodig), SPEC-010 **uitgesteld**.
7. **SPEC-001 gebouwd:** join met sessiecode en unieke gebruikersnaam, deelname-token, wachtkamer, startscherm en een tijdelijke host-ingang. Feature-tests dekken de acceptatiecriteria.
8. **SPEC-006 gebouwd:** puzzelset/puzzel-datamodel, placeholder-seed (DEC-014), sessie aanmaken zonder account, hostsleutel in een `HttpOnly`-cookie op `/host`, sessiescherm met code en actieve spelers, speler verwijderen, spel starten en host-only audio voor type A.
9. **SPEC-002 (type A) en het type A-deel van SPEC-003 gebouwd:** `GET /play` toont alleen de huidige puzzel zonder `is_correct` of audio, één klik op een optie stuurt direct een `Attempt` in, het wachtscherm toont het gekozen antwoord, en de database weigert een tweede poging.
10. **SPEC-004 gebouwd:** `GameFlowService` regelt de overgangen. Na de laatste actieve speler (of **Doorgaan**) gaat de sessie naar `revealed`; spelers zien dan hun eigen keuze, goed of fout en het juiste antwoord op SCR-11/12. De host ziet het juiste antwoord en de klasstatistiek op SCR-17 en start met **Volgende** de volgende puzzel. Verwijderen van de laatste niet-beantwoorde speler triggert de onthulling ook (DEC-010).
11. **SPEC-005 gebouwd:** **Volgende** na de laatste puzzel zet de sessie op `finished`. Spelers en leerkracht zien dan hetzelfde minimale scherm `finished` met alleen **"EINDE"**; `/play`, `/play/wait` en het hostscherm sturen daarheen. Antwoorden en een nieuwe start worden geweigerd.
12. **SPEC-002 (type B en C) gebouwd:** B toont een instrument en soortvakken; tikken of slepen kiest er één en **Klaar** verstuurt. C toont vier fragmenten met eigen afspeelknoppen en vier instrumenten; **Klaar** kan pas bij vier koppelingen. De server beoordeelt C alleen goed bij 4 van 4, weigert onvolledige of dubbele paren en weigert de start van een set met onvolledige puzzeldata. De placeholder-seed heeft nu een A-, B- en C-puzzel.
13. **Laravel-branding verwijderd (2026-12-15):** het eindscherm `finished` gebruikt geen `AppLayout` meer, dus geen sidebar, logo of starterkit-links; het toont alleen **"EINDE"**. De appnaam staat op `Music Lab` en de favicons zijn vervangen door een neutraal muziekicoon.

## 5. Wat **niet** is gedaan

- PR [#1](https://github.com/JochemJolo/Music-Lab-Escape/pull/1) is gemerged in `5b2a67a` en de branch `feat/puzzeltype-b-en-c` is daarna verwijderd. SPEC-006 staat in `cbb4906`, de type A-code van SPEC-002/003 in `f0f9ea6`, SPEC-004 in `790fc07`, SPEC-005 in `8b15fe4`, de type B/C-code van SPEC-002 in `25bee76`, de docs in `9f188d4`, de Vite-fix in `05cde74`.
- De B/C-interactie is gebouwd, maar SCR-08/09 hebben nog geen wireframe en de handmatige controle staat open.
- De seed is nog steeds tijdelijk (DEC-014), maar bevat nu vier aangeleverde instrumentgeluiden: type A en de C-fragmenten gebruiken `trompet.mp3`, `viool.mp3`, `dwarsfluit.mp3` en `drum.mp3`. Er zijn nog geen instrumentafbeeldingen; het A- en B-scherm tonen daarom tekst.
- Geen live update van het spelers- of antwoordscherm. Het sessiescherm heeft een knop **"Vernieuwen"**; de keuze polling/broadcasting staat open in T3.
- T3, T6, T7 en T8 zijn open. T5 en T10 zijn beantwoord.

## 6. Checks: huidige stand

| Check | Uitkomst |
| --- | --- |
| `composer test` (Pint + PHPStan + PHPUnit) | ✅ 125 tests, 122 geslaagd, 3 overgeslagen (Fortify-features uit) |
| `npm run check` (format + lint) | ✅ 69 bestanden geformatteerd, 62 gecontroleerd |
| `npm run types:check` | ✅ |
| `npm run build` | ✅ De Vite-alias is in deze sessie gelijkgetrokken naar `@voidzero-dev/vite-plus-core@8.3.8001`; `package.json` en `package-lock.json` zijn meegewijzigd. |

## 7. Frontier

| Ticket | Vraag | Type |
| --- | --- | --- |
| [T3](map/T3-realtime-sessiestate.md) | Polling of broadcasting, met **30+ spelers** per sessie? | onderzoek |
| [T6](map/T6-theming-multi-school.md) | Theming voor één of meerdere scholen | gesprek |
| [T8](map/T8-deployment-database.md) | Deployment en database, met 30+ spelers | onderzoek |

T3 blokkeert de eerste slice niet als je polling als voorlopige keuze vastlegt; het is wel de belangrijkste technische onzekerheid, zeker met de schaaleis van DEC-011. T5 is beantwoord: de eerste versie gebruikt een vaste seed-set zonder beheerscherm.

## 8. Volgende slice

`SPEC-001` ✅ → `SPEC-006` ✅ → `SPEC-002` (type A, B en C) ✅ → `SPEC-003` ✅ → `SPEC-004` ✅ → `SPEC-005` ✅.

De functionele eerste slice is daarmee compleet: leerkracht start een sessie met de seed-set, spelers joinen met een unieke gebruikersnaam, iedereen speelt dezelfde puzzel van type A, B of C, elk stuurt één antwoord in, bij de laatste (of via "Doorgaan") volgt de onthulling, de leerkracht start de volgende puzzel en na de laatste staat er **"EINDE"**. De opzet moet 30+ spelers aankunnen.

Wat nog rest is geen nieuwe spelslice: de handmatige controle met een klas, het vervangen van de placeholder-seed door echte vragen/afbeeldingen/audio (DEC-014), de wireframes voor SCR-07/08/09 en de realtime-keuze in T3.

## 9. Bekende risico's

1. **De Vite-aliasmismatch is opgelost en gecommit** in `05cde74`: `package.json` en `package-lock.json` staan nu op `@voidzero-dev/vite-plus-core@8.3.8001`; `npm run build` is groen.
2. **SPEC-001 is gecommit in `af25458`, SPEC-006 in `cbb4906`, de type A-code van SPEC-002/003 in `f0f9ea6`, SPEC-004 in `790fc07`, SPEC-005 in `8b15fe4` en de type B/C-code van SPEC-002 in `25bee76`.** Die laatste is via PR #1 gemerged in `5b2a67a`; `main` staat gelijk met `origin/main`.
3. **De seed is een placeholder** (DEC-014): een A-, B- en C-puzzel met vier instrumentgeluiden en alleen labels. De A- en B-schermen vallen daarom terug op tekst; echte vragen en afbeeldingen moeten nog worden aangeleverd. De wireframes zijn ook nog niet op A/B/C toegesneden.
4. **Type B en C hebben geen wireframe en de handmatige controle staat open.** De interactie (tikken en slepen) is gebouwd en getest op de payload, maar de kindvriendelijkheid en de maatvoering op een tablet zijn nog niet in een echte klas gecontroleerd.
5. **FO §2, §6, §8 en §10 zijn niet leidend** en §2 is vervallen. Gebruik ze niet als bron voor gedrag.
6. **Naam:** "Music Lab Escape Room" beschrijft het spel niet meer. Hernoemen is een aparte keuze, geen eis.
7. **Gebruikersnaam is bijna een persoonsgegeven.** Voornaam of nicknaam, geen achternaam; de bewaartermijn staat open in T7 (verwijderen is geregeld in DEC-010).
8. **Schaal:** DEC-011 eist 30+ spelers per sessie. De feature-test maakt 30 spelers aan; test niet met 8. De echte realtime-keuze volgt uit T3.
9. **Puzzel A is onvergefelijk:** één klik is het antwoord (DEC-009). Dat is bewust, maar vraagt om grote, goed gescheiden raakvlakken.
10. **Audio van type A is host-only** (DEC-012): nooit als publiek bestand serveren of per ongeluk in de spelersprops zetten. De audio staat in `resources/audio/`, niet in `public/`.
11. **De host heeft geen account, alleen een hostsleutel** (DEC-013). Wie de cookie kwijt is, kan die sessie niet meer besturen en moet een nieuwe starten; bouw geen impliciete login-afhankelijkheid in de hostroutes.
12. **Geen live spelerslijst of automatische onthulling in de browser:** het hostscherm ververst alleen op knopdruk en spelers zien de onthulling pas na **Vernieuwen**. Dat is een bewuste tussenstand tot T3 is besloten, geen definitieve keuze.
13. **De onthulling is een vaste fase, geen timer:** de sessie blijft in `revealed` tot de leerkracht **Volgende** drukt (DEC-008). Bouw geen automatische volgende puzzel.
14. **Warehouse-check is niet byte-exact** door `core.autocrlf=true`; de commits kloppen wel.
15. **De HTML zegt `lang="en"`** terwijl de spelteksten Nederlands zijn ([F-001](bevindingen/F-001-html-lang-engels.md)). Dat is bewust niet stilzwijgend in SPEC-006 opgelost: de oplossing raakt de locale van de optionele authpagina's en vraagt een keuze.

## 10. Grenzen voor de volgende sessie

- Geen spelcode op een `open` of `voorgesteld` besluit.
- Geen `Room`, sleutels, deuren, score, tijd of ranglijst bouwen.
- Geen leerlingaccounts, e-mailadressen of andere persoonsgegevens.
- Niets wijzigen in `Before the start/`.
- Geen tests verwijderen of verzwakken om een build groen te krijgen.
- Geen `git push`, PR of merge zonder expliciete opdracht.
- Een besluit dat in de chat ontstaat, is pas geldig als het in `docs/besluiten/` staat.

## 11. Eerste drie acties

1. `git status --short` en `git log --oneline -5`; `main` staat gelijk met `origin/main` na de merge van PR #1.
2. Controleer de handmatige flow: sessie maken, spelers laten joinen, spel starten, een A-puzzel met "Speel geluid" en een klik spelen, een B-puzzel met een soortvak en **Klaar** spelen, een C-puzzel met vier fragmenten en vier instrumenten spelen, de automatische onthulling of **Doorgaan** controleren, de klasstatistiek bekijken, met **Volgende** verder gaan en na de laatste puzzel **"EINDE"** controleren op zowel spelers- als hostscherm. Herhaal met 30 spelers als dat lukt.
3. Daarna: vervang de placeholder-seed door echte content (DEC-014), maak de wireframes voor SCR-07/08/09 en beantwoord T3 (realtime) voordat je aan schaal of deployment begint.
