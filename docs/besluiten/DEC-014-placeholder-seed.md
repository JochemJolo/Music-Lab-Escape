# DEC-014 — Tijdelijke placeholder-seed voor de eerste versie

- **Status:** besloten
- **Datum:** 2026-12-09
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-09
- **Gerelateerd:** [DEC-011](DEC-011-seed-set-en-schaal.md), SPEC-002, SPEC-006, SPEC-010
- **Vervangen door:** —

## Context

DEC-011 legt vast dat de eerste versie met een **vaste, meegeleverde puzzelset** werkt. Op het moment van SPEC-006 staan er nog geen echte vragen, instrumenten of audio in de repository. Zonder enige seed kan een leerkracht wel een sessie aanmaken, maar niet starten (AC-11) en is het hostgeluid van type A (AC-12) niet testbaar.

## Opties

| Optie | Voordeel | Nadeel |
| --- | --- | --- |
| A. Kleine placeholder-seed | Sessie starten, spelers verwijderen en hostaudio zijn nu end-to-end testbaar | De inhoud is nog geen lesmateriaal en moet later vervangen worden |
| B. Lege seed-set | Geen tijdelijke inhoud in de repo | Starten blijft geblokkeerd; AC-7, AC-12 en AC-14 blijven open |
| C. Wachten op aangeleverde content | Geen placeholder die per ongeluk definitief lijkt | SPEC-006 kan niet afgerond worden |

## Besluit

**Decision:** De eerste versie krijgt een **kleine, duidelijk gemarkeerde placeholder-seed**: één puzzelset met één type A-puzzel, drie antwoordopties en een gegenereerd testgeluid. De seed staat in `PuzzleSeeder`; het geluid staat in `resources/audio/placeholder-tone.wav`. Deze inhoud is **tijdelijk** en vervangt de echte puzzels en mediabestanden niet. Er komt in v1 nog steeds geen puzzelbeheer of upload (DEC-011, SPEC-010).

> **Historische tekst:** de oorspronkelijke seed hierboven had alleen een A-puzzel en `placeholder-tone.wav`. De aanvullingen van 2026-12-12 en 2026-12-15 hieronder beschrijven de huidige seed (A, B en C met vier instrumentgeluiden); die latere stand geldt.

## Gevolgen

- SPEC-006 kan aantonen dat een gast-host de seed-set krijgt, de sessie start en het type A-geluid via de hostroute afspeelt.
- De placeholder is geen inhoudelijk ontwerp: bij SPEC-002 moeten de echte instrumenten, afbeeldingen en fragmenten worden aangeleverd.
- De placeholder staat niet in `public/`; type A-audio blijft host-only (DEC-012).
- Zodra de echte seed-set bestaat, vervalt deze tijdelijke inhoud zonder dat daar een nieuw besluit voor nodig is.

## Aanvulling 2026-12-12 (SPEC-002)

Met de bouw van type B en C is dezelfde placeholder-set uitgebreid met één B-puzzel (drie soortvakken) en één C-puzzel (vier instrumenten en vier fragmenten). Alle C-fragmenten gebruiken voorlopig `placeholder-tone.wav`. De inhoud blijft tijdelijk en wordt op dezelfde manier vervangen; dit is geen nieuw inhoudelijk ontwerp.

## Aanvulling 2026-12-15 (instrumentgeluid)

De eigenaar heeft vier instrumentfragmenten aangeleverd: `trompet.mp3`, `viool.mp3`, `dwarsfluit.mp3` en `drum.mp3`. Type A gebruikt `trompet.mp3` en elk C-fragment heeft nu een eigen geluid dat bij precies één instrument hoort. `placeholder-tone.wav` blijft alleen in gebruik voor factories en tests. De set blijft tijdelijk testmateriaal (DEC-014).

## Bewijs

- `music-Lab/database/seeders/PuzzleSeeder.php`
- `music-Lab/tests/Feature/HostSessionTest.php` (seed- en audiotests)
- `music-Lab/tests/Feature/TypeBTest.php` en `music-Lab/tests/Feature/TypeCTest.php`
