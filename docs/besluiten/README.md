# Besluitenregister

Eén bestand per besluit. De tekst van een besluit staat **alleen** in dat bestand; andere documenten noemen alleen het ID.

## Statuswaarden

| Status | Betekenis |
| --- | --- |
| `open` | De vraag staat vast, het antwoord nog niet. |
| `voorgesteld` | Er ligt een voorstel met onderbouwing; nog niet bevestigd door de eigenaar. |
| `besloten` | Bevestigd; dit is nu de regel. |
| `afgewezen` | Bewust niet gekozen; blijft vindbaar als historie. |
| `vervangen` | Achterhaald door een later besluit; blijft vindbaar. |

Een besluit met status `open` of `voorgesteld` is **geen** eis. Bouw er niet op zonder het eerst te besluiten.

## Werkwijze

1. Zoek eerst: bestaat er al een besluit over dit onderwerp?
2. Kopieer `TEMPLATE.md` naar `DEC-nnn-<korte-titel>.md`. Gebruik het hoogste bestaande nummer + 1. Hergebruik nooit een ID.
3. Vul datum, status, context, besluit en gevolgen in. Verwijder geen placeholders half.
4. Werk de tabel hieronder bij.
5. Verwijs vanuit FO, TO, spec of code alleen met het ID.
6. Wordt een besluit vervangen? Zet het oude op `vervangen`, voeg `Vervangen door: DEC-nnn` toe en laat het bestaan.

## Register

| ID | Titel | Status | Datum |
| --- | --- | --- | --- |
| [DEC-001](DEC-001-documentautoriteit.md) | Documentautoriteit: FO leidend, projectplan historisch | afgewezen | 2026-12-08 |
| [DEC-002](DEC-002-hybride-spelvorm.md) | Spelvorm uit projectplan, vraagtypen en contentmodel uit FO | besloten | 2026-12-08 |
| [DEC-003](DEC-003-spelverloop.md) | Automatische overgang, één poging, eindscherm "EINDE" | besloten | 2026-12-08 |
| [DEC-004](DEC-004-verhaal-schrappen.md) | Verhaal en ruimtes geschrapt | besloten | 2026-12-08 |
| [DEC-005](DEC-005-individuele-spelers.md) | Individuele spelers met alleen een gebruikersnaam | besloten | 2026-12-08 |
| [DEC-006](DEC-006-geforceerd-doorgaan.md) | Leerkracht kan geforceerd doorgaan | besloten | 2026-12-08 |
| [DEC-007](DEC-007-puzzeltype-c.md) | Puzzeltype C: 4 fragmenten, 4 instrumenten, alles goed | besloten | 2026-12-08 |
| [DEC-008](DEC-008-volgende-puzzel.md) | Na de onthulling bepaalt de leerkracht de volgende puzzel | besloten | 2026-12-08 |
| [DEC-009](DEC-009-puzzel-a-direct.md) | Puzzel A verstuurt direct, zonder "Klaar" | besloten | 2026-12-08 |
| [DEC-010](DEC-010-deelname-regels.md) | Geen late join; leerkracht kan een speler verwijderen | besloten | 2026-12-08 |
| [DEC-011](DEC-011-seed-set-en-schaal.md) | Eerste versie: vaste seed-set en minimaal 30 spelers | besloten | 2026-12-08 |
| [DEC-012](DEC-012-geluid-door-leerkracht.md) | Geluid bij puzzel A speelt alleen de leerkracht af | besloten | 2026-12-08 |
| [DEC-013](DEC-013-geen-account-nodig.md) | Een sessie starten kan zonder account | besloten | 2026-12-08 |
| [DEC-014](DEC-014-placeholder-seed.md) | Tijdelijke placeholder-seed voor de eerste versie | besloten | 2026-12-09 |

## Nog geen besluit

Deze onderwerpen zijn nog niet besloten en staan als ticket in [MAP.md](../MAP.md): realtime (T3), theming (T6), privacy en toegankelijkheid (T7), deployment en database (T8).
