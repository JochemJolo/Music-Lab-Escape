# Ontwerpregister — schermen en wireframes

Dit register beantwoordt: *is dit scherm al ontworpen, en waar staat het?* De schermen zelf staan als PNG in deze map; de flow staat in het [projectplan](../projectplan.md), de puzzeltypen in het [FO §5](../functioneel-ontwerp.md#5-de-drie-puzzeltypen).

## Bestanden

| Bestand | Herkomst | Inhoud |
| --- | --- | --- |
| `schermen-v1.png` | `Before the start/Mijn Technisch ontwerp.png` | Eerste schermflow |
| `schermen-v2.png` | `Before the start/Technisch ontwerp van AI.png` | Tweede schermflow, met quizkeuze en antwoordschermen |

De PNG's zijn schetsen, geen specificatie. Bij twijfel wint het projectplan voor de flow en het FO §5 voor de puzzeltypen.

## Schermregister

Status: **geschetst** = staat op een wireframe · **beschreven** = alleen tekstueel · **ontbreekt** = nog niet ontworpen.

| ID | Scherm | Actor | Status | Wireframe | Spec |
| --- | --- | --- | --- | --- | --- |
| SCR-01 | Startscherm | bezoeker | geschetst | v1, v2 | SPEC-001 |
| SCR-02 | Inlogscherm | leerkracht | beschikbaar, optioneel | — | DEC-013 |
| SCR-03 | Codescherm (join) | speler | geschetst | v1, v2 | SPEC-001 |
| SCR-04 | Wachtkamer | speler | beschreven | — | SPEC-001 |
| SCR-05 | Puzzelsetkeuze | leerkracht | geschetst | v2 | SPEC-006 |
| SCR-06 | Sessiescherm (host) | leerkracht | geschetst | v1, v2 | SPEC-006 |
| SCR-07 | Puzzelscherm A — instrument horen | speler | ontbreekt | — | SPEC-002 |
| SCR-08 | Puzzelscherm B — soort kiezen | speler | ontbreekt | — | SPEC-002 |
| SCR-09 | Puzzelscherm C — 4 fragmenten aan 4 instrumenten | speler | ontbreekt | — | SPEC-002 |
| SCR-10 | Wachtscherm na antwoord | speler | geschetst | v1, v2 | SPEC-003 |
| SCR-11 | Goedscherm | speler | geschetst | v1, v2 | SPEC-004 |
| SCR-12 | Foutscherm | speler | geschetst | v1, v2 | SPEC-004 |
| SCR-13 | Voortgangsscherm | leerkracht | **vervallen** | — | — |
| SCR-14 | Eindscherm (toont alleen "EINDE") | speler + leerkracht | geschetst | v1, v2 | SPEC-005 |
| SCR-15 | Resultatenoverzicht | leerkracht | **vervallen** | — | — |
| SCR-16 | Puzzel toevoegen | leerkracht | **uitgesteld** (DEC-011) | — | SPEC-010 |
| SCR-17 | Goedeantwoordscherm (klassikaal) | leerkracht | beschreven | v1, v2 | SPEC-004 |

## Nog te ontwerpen

De drie puzzelschermen (SCR-07/08/09) zijn het hart van het spel en hebben **geen** eigen wireframe in `docs/ontwerp/`. Ze zijn inmiddels wel gebouwd (zie de regel hieronder); een eigen schets blijft gewenst. `Before the start/Puzzel B+C.png` is een ruwe schets uit de beginfase. Type C is vastgelegd (4 fragmenten, 4 instrumenten, alles goed) in [DEC-007](../besluiten/DEC-007-puzzeltype-c.md); de schermen zelf zijn nog niet als wireframe vastgelegd. Type A heeft op het spelersscherm **geen** afspeelknop: de leerkracht bedient het geluid vanaf SCR-06 ([DEC-012](../besluiten/DEC-012-geluid-door-leerkracht.md)). Het spel start zonder login; SCR-02 is alleen de bestaande starterkit-pagina en geen onderdeel van de flow ([DEC-013](../besluiten/DEC-013-geen-account-nodig.md)).

SCR-07, SCR-08 en SCR-09 (de drie puzzeltypen), SCR-11/12 (onthulling) en SCR-14 (eindscherm) zijn inmiddels gebouwd zonder eigen wireframe; de schetsen blijven gewenst.

## SCR-17 Goedeantwoordscherm

Dit scherm past bij de klassikale, synchrone flow uit [DEC-002](../besluiten/DEC-002-hybride-spelvorm.md): "het aantal spelers dat het goed had" is pas betekenisvol als alle spelers dezelfde vraag krijgen. De inhoud volgt uit [DEC-003](../besluiten/DEC-003-spelverloop.md). Niet-beantwoorde spelers tellen als niet goed (DEC-006).

## Vervallen schermen

- **SCR-13 Voortgangsscherm** — vervallen (DEC-003): de leerkracht ziet dezelfde puzzel als de klas.
- **SCR-15 Resultatenoverzicht** — vervallen (DEC-003): de klassestatistiek staat al op SCR-17, en het eindscherm toont alleen "EINDE".

## Ontwerprichtlijnen

De lat: **een kind uit de bovenbouw van de basisschool snapt zonder uitleg wat het moet doen.**

- Grote letters: minimaal 18 px voor tekst, 24 px of groter voor antwoorden en knoppen.
- Grote raakvlakken; sleepbare items ruim bemeten.
- Heldere, onderscheidende kleuren per antwoordoptie.
- Kleur is nooit het enige signaal: altijd ook een label, icoon of tekst.
- Eén taak per scherm; instructie in enkele korte woorden.
- Sleepbare items hebben een zichtbaar doelvak; tikken werkt als alternatief.
- Geen verhaal, geen tijdsdruk, geen score.

Toets elk nieuw scherm hieraan voordat je het als "klaar" beschouwt.

## Regels voor een schermwijziging

1. Wijzig eerst het FO of de spec.
2. Werk dit register bij (status, wireframe, spec).
3. Bouw daarna de UI.
4. Verwijs in de commit naar het scherm-ID en de spec.
