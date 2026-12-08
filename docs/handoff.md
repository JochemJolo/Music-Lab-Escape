# Handoff — Music Lab Escape Room

> **Opgesteld:** 2026-12-08 · **Branch:** `main` · **HEAD:** `c8b6aba`
> **Voor:** een sessie met verse context. Lees dit bestand eerst, daarna `AGENTS.md`.
> **Status van de repo:** documentatie- en skilllaag aanwezig, basischecks groen, **nog niet gecommit**. Geen spelcode.

## 1. Waar het project staat

- `music-Lab/` is een Laravel 13 + Inertia 3 + React 19 + TypeScript + Tailwind 4-starterkit met Fortify. Alleen `welcome`, `dashboard`, auth- en settingspagina's, één `User`-model en de users/cache/jobs-migraties.
- **Er bestaat nog geen speldomein:** geen `Session`, `Player`, `Puzzle`, `PuzzleFragment`, `Attempt`, geen policies, geen spelroutes.
- De documentatie in `docs/` is de onderhoudbare bron; `Before the start/` is historisch en wordt niet bewerkt.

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
| [DEC-001](besluiten/DEC-001-documentautoriteit.md) | Afgewezen (FO in alles leidend) |

Kort: een klassikale muziekquiz. Elke speler ziet dezelfde puzzel, stuurt één antwoord in, en zodra de laatste dat doet (of de leerkracht forceert) volgt de onthulling. De leerkracht drukt daarna op "Volgende". Na de laatste puzzel staat er "EINDE".

## 3. Datamodel in één blik

```text
User 1──* Session (host)
Session 1──* Player
Session 1──1 PuzzleSet
PuzzleSet 1──* Puzzle
Puzzle 1──* PuzzleOption      (A/B: antwoordopties; C: 4 instrumenten)
Puzzle 1──* PuzzleFragment    (alleen C: 4 audiofragmenten)
Player 1──* Attempt
Puzzle 1──* Attempt           (uniek per speler per puzzel)
```

`Player` heeft `removed_at` voor zacht verwijderen (DEC-010). Geen `Room`, geen sleutels, geen deuren, geen per-speler voortgang door de puzzels.

## 4. Wat de vorige sessies hebben gedaan

1. Vier warehouse-repo's opgehaald op de commits uit `repos.lock` en zes skills geïnstalleerd in `.opencode/skills/`.
2. `AGENTS.md` geschreven met routine, checks en grenzen.
3. `docs/` opgezet: projectplan, FO, TO, glossary, besluitenregister, bevindingenregister, ontwerpregister, spec-index, MAP met T1…T10 en bronnenoverzicht.
4. Baseline gerepareerd: PHPStan crashte op de 128M-limiet (nu `--memory-limit=512M` in `composer.json`) en vijf frontend-bestanden waren niet geformatteerd.
5. DEC-002 t/m DEC-011 vastgelegd; alle documentatie daarop aangepast.
6. Zes specs geschreven (SPEC-001 t/m SPEC-006), alle op **in review**; SPEC-010 op **uitgesteld**.

## 5. Wat **niet** is gedaan

- Geen spelcode, migraties, modellen, routes of tests.
- De zes specs zijn geschreven maar **nog niet vastgesteld**; de eigenaar moet ze nog reviewen.
- Niets gecommit, gepusht of gemerged.
- T3, T6, T7 en T8 zijn open. T5 en T10 zijn beantwoord.

## 6. Checks: huidige stand

| Check | Uitkomst |
| --- | --- |
| `composer test` (Pint + PHPStan + PHPUnit) | ✅ 39 tests, 36 geslaagd, 3 overgeslagen (Fortify-features uit) |
| `npm run check` (format + lint) | ✅ 61 bestanden |
| `npm run types:check` | ✅ |

Deze checks zijn gedraaid vóór de laatste documentatiewijzigingen. Documentatie beïnvloedt de build niet, maar draai ze opnieuw bij de eerste codewijziging.

## 7. Frontier

| Ticket | Vraag | Type |
| --- | --- | --- |
| [T3](map/T3-realtime-sessiestate.md) | Polling of broadcasting, met **30+ spelers** per sessie? | onderzoek |
| [T6](map/T6-theming-multi-school.md) | Theming voor één of meerdere scholen | gesprek |
| [T8](map/T8-deployment-database.md) | Deployment en database, met 30+ spelers | onderzoek |

T3 blokkeert de eerste slice niet als je polling als voorlopige keuze vastlegt; het is wel de belangrijkste technische onzekerheid, zeker met de schaaleis van DEC-011. T5 is beantwoord: de eerste versie gebruikt een vaste seed-set zonder beheerscherm.

## 8. Eerste slice

`SPEC-001` (join + wachtkamer) → `SPEC-002` (alleen type A) → `SPEC-003` (één poging) → `SPEC-004` (auto-overgang, onthulling, forceerknop) → `SPEC-006` (host start).

Daarmee is er een werkende verticale slice: leerkracht start een sessie met de seed-set, spelers joinen met een unieke gebruikersnaam, iedereen ziet dezelfde puzzel, elk stuurt één antwoord in, en bij de laatste (of via "Doorgaan") volgt de onthulling. De opzet moet 30+ spelers aankunnen.

## 9. Bekende risico's

1. **`music-Lab/package.json` en `package-lock.json` waren al gewijzigd** vóór de eerste sessie (`vite-plus` van `1.4.0` naar `^1.8.0`). Niet van de agent. Bewust committen of terugdraaien.
2. **Alles is nog untracked/uncommitted.** Bepaal eerst of het werk uit de vorige sessies al gecommit is.
3. **De wireframes passen bij de klassikale flow**, maar de vraag- en antwoordschermen zijn gemaakt voor meerkeuze/open tekst. Ze moeten opnieuw voor A, B en C.
4. **FO §2, §6, §8 en §10 zijn niet leidend** en §2 is vervallen. Gebruik ze niet als bron voor gedrag.
5. **Naam:** "Music Lab Escape Room" beschrijft het spel niet meer. Hernoemen is een aparte keuze, geen eis.
6. **Gebruikersnaam is bijna een persoonsgegeven.** Voornaam of nicknaam, geen achternaam; bewaartermijn en verwijderen staan open in T7.
7. **Schaal:** DEC-011 eist 30+ spelers per sessie. Test niet met 8; ontwerp en meet met 30+.
8. **Puzzel A is onvergefelijk:** één klik is het antwoord (DEC-009). Dat is bewust, maar vraagt om grote, goed gescheiden raakvlakken.
9. **Warehouse-check is niet byte-exact** door `core.autocrlf=true`; de commits kloppen wel.

## 10. Grenzen voor de volgende sessie

- Geen spelcode op een `open` of `voorgesteld` besluit.
- Geen `Room`, sleutels, deuren, score, tijd of ranglijst bouwen.
- Geen leerlingaccounts, e-mailadressen of andere persoonsgegevens.
- Niets wijzigen in `Before the start/`.
- Geen tests verwijderen of verzwakken om een build groen te krijgen.
- Geen `git push`, PR of merge zonder expliciete opdracht.
- Een besluit dat in de chat ontstaat, is pas geldig als het in `docs/besluiten/` staat.

## 11. Eerste drie acties

1. `git status --short` en `git log --oneline -5`; bepaal of het docs/skills-werk al gecommit is.
2. Laat de eigenaar SPEC-001 t/m SPEC-006 reviewen en zet ze op `vastgesteld`.
3. Begin daarna de eerste slice: join-flow met unieke gebruikersnaam en de wachtkamer.
