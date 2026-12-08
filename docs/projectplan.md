# Projectplan — Music Lab Escape Room

> **Status:** leidend voor spelvorm, schermen, flow en rollen · **Versie:** 1.4 · **Bijgewerkt:** 2026-12-08
> **Bron:** `Before the start/projectplan Music escape room.yaml`
> **Besluit:** [DEC-002](besluiten/DEC-002-hybride-spelvorm.md)
>
> Dit plan beschrijft de **klassikale, docentgestuurde quizvorm**: alle spelers krijgen tegelijk dezelfde puzzel en de volgorde ligt vast. De **vraagtypen** en het **contentmodel** komen uit het [functioneel ontwerp](functioneel-ontwerp.md), niet uit dit plan.

## 1. Spelvorm

- Eén leerkracht host een sessie met een sessiecode, **zonder account** (DEC-013).
- Spelers joinen met de code en een **gebruikersnaam**; ze hebben geen account nodig (DEC-005).
- Joinen kan alleen voordat het spel start; late join bestaat niet (DEC-010).
- De leerkracht kan een speler verwijderen (DEC-010).
- De leerkracht start het spel.
- Alle spelers zien dezelfde puzzel op hetzelfde moment.
- Elke speler stuurt **één** antwoord in en wacht daarna.
- De leerkracht speelt het geluid van puzzel A af; spelers hebben geen afspeelknop (DEC-012).
- Zodra **alle** spelers hebben geantwoord, gaat de vraag automatisch naar de **onthulling**.
- De leerkracht kan eerder doorgaan met de knop **"Doorgaan"** als een speler niet antwoordt (DEC-006).
- Na de onthulling drukt de leerkracht op **"Volgende"** om de volgende puzzel te starten (DEC-008).
- Na de onthulling is geen nieuwe poging mogelijk.
- De leerkracht ziet hoeveel spelers het goed hadden.
- Na de laatste puzzel volgt één eindscherm met **"EINDE"**.
- Een sessie moet minstens 30 spelers aankunnen (DEC-011).

## 2. Eisen (MoSCoW)

Letterlijke eisen uit het oorspronkelijke plan, met de status na DEC-002.

| Prioriteit | Eis | Status na DEC-002 |
| --- | --- | --- |
| Moet | Startscherm met drie keuzes: inloggen (rechtsboven, **optioneel**), sessie starten, sessiecode invullen. Sessie starten en code invullen zijn aparte pagina's | Leidend; inloggen is niet nodig (DEC-013) |
| Moet | Sessiescherm (host) met sessiecode en aantal deelnemers | Leidend |
| Moet | Codescherm: tekstbalk waar de speler de code invult | Leidend |
| Moet | Vragenlijstkeuzescherm, alleen zichtbaar voor degene die de sessie start | Leidend, heet nu **puzzelsetkeuze** |
| Moet | Vraagscherm met vraag en antwoordmogelijkheden, antwoordscherm met meerkeuze of tekstvak (open vraag) | **Gewijzigd:** de drie puzzeltypen A/B/C uit FO §5; geen open tekstvak |
| Moet | Wachtscherm na het antwoord: laadicoon en gekozen antwoord | Leidend |
| Moet | Goedscherm (groen, vinkje, jouw antwoord) en foutscherm (rood, kruis, goede antwoord en jouw antwoord) | Leidend |
| Moet | Goedeantwoordscherm: vraag, goede antwoord, aantal spelers met het goede antwoord | **Weer geldig** (synchrone flow) |
| Moet | Eindscherm, voor iedereen gelijk, met een eindwoord | Leidend; toont alleen **"EINDE"** (DEC-003) |
| Zou moeten | Leerkrachtomgeving: inloggen, vragen, audio en iconen toevoegen | **Niet nodig in v1:** geen account nodig (DEC-013); vaste seed-set (DEC-011) |
| Kan | Eigen achtergronden uploaden | Open — T6 |

## 3. Wat het projectplan niet regelt

Deze onderdelen komen uit het FO of zijn nog open:

| Onderdeel | Bron |
| --- | --- |
| De drie puzzeltypen en hun interactie | [FO §5](functioneel-ontwerp.md#5-de-drie-puzzeltypen) + [DEC-007](besluiten/DEC-007-puzzeltype-c.md) |
| Puzzel, puzzeloptie, puzzelfragment, puzzelset, poging | FO-contentmodel, zonder `Room` |
| Spelers zijn individuen met alleen een gebruikersnaam | **Besloten:** [DEC-005](besluiten/DEC-005-individuele-spelers.md) |
| Verhaal en ruimtes | **Besloten:** geschrapt — [DEC-004](besluiten/DEC-004-verhaal-schrappen.md) |
| Score, tijd, pogingen, onthulling | **Besloten:** [DEC-003](besluiten/DEC-003-spelverloop.md) |
| Theming en meerdere scholen | **Open** — [T6](map/T6-theming-multi-school.md) |
| Privacy en toegankelijkheid | **Open** — [T7](map/T7-privacy-toegankelijkheid.md) |

## 4. Wat vervalt uit het oude plan

- **Open tekstvraag / "eigen antwoord"-scherm.** Het FO kent alleen gesloten interacties (A, B, C).
- **Ruimtes, sleutels en deuren.** Die horen bij het escape-roommodel en zijn geschrapt: zie [DEC-004](besluiten/DEC-004-verhaal-schrappen.md).

## 5. Schermen

Zie [docs/ontwerp/README.md](ontwerp/README.md). De wireframes (`schermen-v1.png`, `schermen-v2.png`) horen bij deze flow en zijn weer bruikbaar, behalve de vraag- en antwoordschermen: die moeten opnieuw voor A, B en C.

## 6. Ontwerprichtlijnen

De lat is: **een kind uit de bovenbouw van de basisschool snapt zonder uitleg wat het moet doen.**

- Grote letters: minimaal 18 px voor tekst, 24 px of groter voor antwoorden en knoppen.
- Grote raakvlakken: knoppen en sleepbare items ruim bemeten.
- Heldere, onderscheidende kleuren voor antwoordopties.
- Kleur is nooit het enige signaal: altijd ook een label, icoon of tekst (groen + vinkje, rood + kruis).
- Eén taak per scherm, instructie in maximaal enkele korte woorden.
- Sleepbare items hebben een zichtbaar doelvak; tikken werkt als alternatief voor slepen.
- Geen verhaal, geen extra schermen, geen tijdsdruk.

Zie ook [ontwerp/README.md § Ontwerprichtlijnen](ontwerp/README.md#ontwerprichtlijnen).
