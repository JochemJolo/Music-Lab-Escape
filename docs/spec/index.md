# Spec-index

Een spec beschrijft de acceptatiecriteria van één verticale slice. De spec is **lager** dan het projectplan, het FO en het TO: hij mag ze niet tegenspreken en geen nieuwe eisen verzinnen.

## Statuswaarden

`te schrijven` · `in review` · `vastgesteld` · `uitgesteld` · `vervallen` · `vervangen`

`uitgesteld` betekent: bewust buiten de eerste versie, geen onderdeel van de huidige bouw. `vervallen` betekent: dit is geen eis meer.

Bouw een slice pas als de spec `vastgesteld` is, of als de eigenaar expliciet een prototype toestaat.

## Overzicht

| ID | Slice | Actor | Status | Schermen | Eis in |
| --- | --- | --- | --- | --- | --- |
| [SPEC-001](SPEC-001-binnenkomen.md) | Binnenkomen: code + gebruikersnaam, wachtkamer | speler | vastgesteld | SCR-01, SCR-03, SCR-04 | DEC-005, DEC-010, DEC-013, FO §3 |
| [SPEC-002](SPEC-002-puzzel-spelen.md) | Puzzel spelen (type A/B/C) | speler + leerkracht | vastgesteld | SCR-06, SCR-07, SCR-08, SCR-09 | FO §5, DEC-007, DEC-009, DEC-012 |
| [SPEC-003](SPEC-003-antwoord-inzenden.md) | Antwoord insturen (één poging) en wachten | speler | vastgesteld | SCR-10 | DEC-003 |
| [SPEC-004](SPEC-004-onthulling.md) | Automatische onthulling, geforceerd doorgaan en klassestatistiek | speler + leerkracht | vastgesteld | SCR-11, SCR-12, SCR-17 | DEC-003, DEC-006, DEC-008 |
| [SPEC-005](SPEC-005-eindscherm.md) | Eindscherm met "EINDE" | speler + leerkracht | vastgesteld | SCR-14 | DEC-003, DEC-008 |
| [SPEC-006](SPEC-006-sessie-starten.md) | Sessie starten als host | leerkracht (zonder account) | vastgesteld | SCR-05, SCR-06 | projectplan, DEC-010, DEC-011, DEC-012, DEC-013 |
| SPEC-007 | ~~Inloggen~~ | — | **vervallen** | SCR-02 | DEC-013 |
| SPEC-008 | ~~Voortgang volgen~~ | — | **vervallen** | — | DEC-003 |
| SPEC-009 | ~~Resultaten bekijken~~ | — | **vervallen** | — | DEC-003 |
| [SPEC-010](SPEC-010-puzzels-beheren.md) | Puzzels en media beheren | leerkracht | **uitgesteld** | SCR-16 | DEC-011 |

## Volgorde

De eerste verticale slice is **SPEC-001 → SPEC-006 → SPEC-002 (type A, B en C) → SPEC-003 → SPEC-004 → SPEC-005**. Daarmee kan een leerkracht een sessie starten, krijgen alle spelers dezelfde puzzel van elk type, stuurt elke speler één antwoord in, gaat de sessie automatisch verder zodra iedereen heeft geantwoord of de leerkracht forceert, ziet de klas het resultaat en volgt na de laatste puzzel **"EINDE"**. Alle drie de puzzeltypen zijn gebouwd. Wat nog rest is handmatige controle met echte content en de realtime-keuze (T3); SPEC-010 blijft uitgesteld.

## Werkwijze

1. Kopieer `TEMPLATE.md` naar `SPEC-nnn-<slice>.md`.
2. Verwijs naar de exacte eis in het projectplan of het FO §5, en naar het scherm-ID.
3. Schrijf acceptatiecriteria die **waar of onwaar** kunnen zijn, niet "werkt goed".
4. Koppel elk criterium aan een test of een handmatige controle.
5. Werk deze tabel bij.
