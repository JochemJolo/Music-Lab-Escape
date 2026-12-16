# Functioneel ontwerp — Music Lab Escape Room

> **Status:** gedeeltelijk leidend · **Versie:** 1.6 · **Bijgewerkt:** 2026-12-16
> **Opdrachtgever:** Shihab · **Opsteller:** [naam invullen]
> **Bron:** `Before the start/Functioneel ontwerp Music Lab Escape Room.docx`
> **Besluit:** [DEC-002](besluiten/DEC-002-hybride-spelvorm.md), [DEC-003](besluiten/DEC-003-spelverloop.md), [DEC-004](besluiten/DEC-004-verhaal-schrappen.md), [DEC-005](besluiten/DEC-005-individuele-spelers.md), [DEC-007](besluiten/DEC-007-puzzeltype-c.md), [DEC-009](besluiten/DEC-009-puzzel-a-direct.md), [DEC-010](besluiten/DEC-010-deelname-regels.md), [DEC-011](besluiten/DEC-011-seed-set-en-schaal.md), [DEC-012](besluiten/DEC-012-geluid-door-leerkracht.md), [DEC-013](besluiten/DEC-013-geen-account-nodig.md)
>
> **Reikwijdte na DEC-002/004/005/007:** dit document is alleen leidend voor **§5 (de drie puzzeltypen)** en het **contentmodel zonder `Room`**. Spelvorm, schermen, flow en rollen komen uit het [projectplan](projectplan.md); de schermen zelf staan in het [ontwerpregister](ontwerp/README.md). §2 (ruimtes) is **vervallen** (DEC-004). §6 (sleutel/deur), §8 (eigen tempo) en §10 (schermen) zijn **niet** leidend: zie [DEC-003](besluiten/DEC-003-spelverloop.md) en [DEC-004](besluiten/DEC-004-verhaal-schrappen.md).
>
> Dit is de onderhoudbare Markdown-versie. De oorspronkelijke .docx blijft als export bewaard.

## 1. Doel van dit document

Dit document beschrijft **wat** de game doet en **hoe** de speler en de leerkracht ermee werken. **Hoe** het gebouwd wordt, staat in het [technisch ontwerp](technisch-ontwerp.md). Beslissingen en afwijkingen staan in het [besluitenregister](besluiten/README.md).

## 2. Verhaal en setting

> ❌ **Vervallen (DEC-004).** Het verhaal, de drie ruimtes, de sleutels en de deuren bestaan niet meer. Deze sectie blijft staan als historie en is geen eis.

De spelers zijn leerlingen die in het Music Lab zijn opgesloten. Een gekke professor heeft alle instrumenten door elkaar gehaald en de deuren op slot gedaan. Alleen wie de muzikale puzzels oplost, krijgt de sleutels en kan ontsnappen.

Het Music Lab bestaat uit **drie ruimtes**. In elke ruimte lost het groepje een aantal puzzels op. Zijn alle puzzels van een ruimte opgelost, dan gaat de deur naar de volgende ruimte open. Na de derde ruimte is het groepje ontsnapt.

## 3. Doelgroep

- Leerlingen uit de bovenbouw van de basisschool (groep 6 t/m 8) en hun leerkracht.
- Elk kind speelt **voor zichzelf**, op een eigen scherm (DEC-005).
- De stijl is kleurrijk, met grote knoppen, korte teksten en geen moeilijke woorden.
- De leerkracht is beheerder en host van de sessie.
- Aan leerlingen worden **geen persoonsgegevens** gevraagd en er is **geen account** nodig; alleen een gebruikersnaam (voornaam of nicknaam).

## 4. Muzikale leerdoelen

- De leerling leert welke verschillende muziekinstrumenten er zijn.
- De leerling leert welke soorten instrumenten er zijn.
- De leerling leert welk geluid een instrument hoort te maken.

## 5. De drie puzzeltypen

### Puzzel A — Welk instrument hoor je?

De **leerkracht** speelt een kort geluidsfragment af voor de hele klas (DEC-012). De speler ziet 2 tot 4 afbeeldingen van instrumenten en klikt het juiste instrument aan. Die klik is **direct het antwoord**: er is geen bevestigknop (DEC-009). De leerkracht kan het geluid opnieuw starten; het spelersscherm heeft geen afspeelknop en ontvangt geen audiobestand.

### Puzzel B — Welke soort is dit?

De speler ziet een instrument en een aantal vakken met soorten (bijvoorbeeld strijk, blaas, slag). De speler sleept het instrument naar het juiste vak of tikt het vak aan.

### Puzzel C — Fragmenten aan instrumenten koppelen

De puzzel bestaat uit **precies 4 fragmenten en 4 instrumenten**. Elk fragment hoort bij precies één instrument. De speler sleept de fragmenten naar de juiste instrumenten of tikt eerst een fragment en dan een instrument aan.

De puzzel is pas **goed als alle vier de koppelingen kloppen**. Er is geen deelscore. Zie [DEC-007](besluiten/DEC-007-puzzeltype-c.md).

## 6. Feedback en moeilijkheid

| Situatie | Wat ziet en hoort de speler |
| --- | --- |
| Antwoord ingevoerd | Wachtscherm met laadicoon en het gekozen antwoord |
| Goed antwoord | Groene achtergrond, groot vinkje, vrolijk geluid, het gekozen antwoord |
| Fout antwoord | Rode achtergrond, groot kruis, zacht foutgeluid (niet bedreigend), het goede antwoord en het gekozen antwoord |
| Puzzel opgelost | ❌ vervallen (DEC-004) |
| Ruimte klaar | ❌ vervallen (DEC-004) |

### Wanneer is het spel gewonnen?

> **Na DEC-003:** het spel is klaar als de laatste puzzel van de puzzelset is behandeld. Het eindscherm toont alleen **"EINDE"**; geen tijd, score of aantal pogingen. Een fout antwoord is nooit fataal: er is geen game over.

## 7. Sessie en rollen

- De leerkracht start **zonder account** een sessie en kiest een puzzelset (DEC-013).
- Het sessiescherm toont de sessiecode en het aantal deelnemende spelers.
- Elke speler vult op een eigen scherm de sessiecode en een gebruikersnaam in. Een account is niet nodig (DEC-005).
- Joinen kan alleen voordat het spel start; late join bestaat niet (DEC-010).
- De leerkracht kan een speler verwijderen, ook tijdens het spel (DEC-010).
- De leerkracht start het spel. Alle spelers krijgen tegelijk dezelfde puzzel.
- Zodra alle spelers hebben geantwoord, gaat de sessie automatisch naar de onthulling (DEC-003). De leerkracht kan met "Doorgaan" forceren (DEC-006) en start daarna met "Volgende" de volgende puzzel (DEC-008).
- De leerkracht ziet per puzzel hoeveel spelers het goed hadden. Er is geen tijd- of voortgangsoverzicht per speler.
- Een sessie moet minstens 30 spelers aankunnen (DEC-011).

## 8. Spelflow van de speler

> ⚠ **Niet leidend na DEC-002/003.** Deze flow beschrijft eigen tempo en ruimtes. De geldende flow staat in [projectplan.md §1](projectplan.md#1-spelvorm): automatisch verder zodra alle spelers hebben geantwoord, dan de onthulling.

1. Speler vult sessiecode en gebruikersnaam in.
2. Wachten tot de leerkracht het spel start.
3. De eerste puzzel verschijnt.
4. Speler geeft antwoord; het wachtscherm toont het gekozen antwoord.
5. Zodra iedereen heeft geantwoord, komt de onthulling: goed- of foutscherm met het goede antwoord.
6. De volgende puzzel verschijnt automatisch.
7. Na de laatste puzzel volgt het eindscherm met "EINDE".

## 9. Use cases

| Actor | Use case |
| --- | --- |
| Speler | Sessiecode en gebruikersnaam invullen |
| Speler | Puzzel oplossen (A klikken, B slepen, C koppelen) |
| Speler | Geluid opnieuw afspelen |
| Speler | Onthulling zien en daarna het eindscherm |
| Leerkracht | Inloggen — **optioneel**, niet nodig om te hosten (DEC-013) |
| Leerkracht | Sessie starten en puzzelset kiezen |
| Leerkracht | Geforceerd doorgaan als een speler niet antwoordt |
| Leerkracht | Klassestatistiek per puzzel zien |
| Leerkracht | Puzzel toevoegen (vraag, antwoorden, audio, afbeelding) — **niet in v1**, DEC-011 |
| Leerkracht | Audio en afbeeldingen uploaden — **niet in v1**, DEC-011 |

## 10. Schermen

| Scherm | Voor wie | Inhoud |
| --- | --- | --- |
| Startscherm | Iedereen | Titel, knop Sessie starten, knop Code invullen, inloggen optioneel rechtsboven |
| Inlogscherm | Leerkracht | Optioneel; niet nodig voor het spel (DEC-013). E-mailadres, wachtwoord, knop Inloggen |
| Puzzelsetkeuze | Leerkracht | Lijst met puzzelsets, knop Kies |
| Sessiescherm | Leerkracht | Sessiecode groot, aantal spelers, lijst met gebruikersnamen, knop Start spel, knop Doorgaan, knop Speel geluid (type A), verwijderknop per speler |
| Codescherm | Speler | Tekstbalk voor de sessiecode, tekstbalk voor de gebruikersnaam, knop Meedoen |
| Wachtkamer | Speler | Tekst "Even wachten tot de leerkracht start", gebruikersnaam |
| Puzzelscherm A | Speler | 2 tot 4 afbeeldingen van instrumenten; **geen afspeelknop** (DEC-012) |
| Puzzelscherm B | Speler | Instrument in het midden, vakken met soorten |
| Puzzelscherm C | Speler | 4 fragmenten met afspeelknoppen, 4 instrumenten als doelvak |
| Wachtscherm | Speler | Laadicoon en het gekozen antwoord |
| Goedscherm | Speler | Groen, vinkje, antwoord |
| Foutscherm | Speler | Rood, kruis, goede antwoord en jouw antwoord |
| Goedeantwoordscherm | Leerkracht | Vraag, goede antwoord, aantal spelers dat het goed had — geldig (DEC-003) |
| Voortgangsscherm | Leerkracht | ❌ vervallen (DEC-003) |
| Eindscherm | Speler en leerkracht | Toont alleen **"EINDE"** (DEC-003) |
| Resultatenoverzicht | Leerkracht | ❌ vervallen (DEC-003) |
| Puzzel toevoegen | Leerkracht | ❌ niet in v1; vaste seed-set (DEC-011) |

Zie [docs/ontwerp/README.md](ontwerp/README.md) voor de koppeling met de wireframes en welke schermen nog ontbreken.

## 11. Open punten

Deze punten zijn nog niet besloten en mogen niet stilzwijgend in code worden ingevuld. Zie [MAP.md](MAP.md) en [besluiten/](besluiten/README.md).

| # | Open punt | Waar |
| --- | --- | --- |
| 1 | ~~Is het FO leidend of het oude projectplan?~~ Besloten: hybride | [DEC-002](besluiten/DEC-002-hybride-spelvorm.md) |
| 2 | ~~Puzzeltypen en datamodel: interactie per type~~ Besloten: A klikken, B slepen, C 4 paren alles-goed | [DEC-007](besluiten/DEC-007-puzzeltype-c.md) |
| 3 | Sessie en realtime: polling of WebSockets? | [MAP T3](map/T3-realtime-sessiestate.md) |
| 4 | ~~Volgorde, onthulling, pogingen, eindscherm~~ Besloten | [DEC-003](besluiten/DEC-003-spelverloop.md) |
| 5 | ~~Scope van docent-CRUD en uploads~~ Besloten: vaste seed-set in v1 | [DEC-011](besluiten/DEC-011-seed-set-en-schaal.md) |
| 6 | Theming en meerdere scholen (logo/kleuren) | [MAP T6](map/T6-theming-multi-school.md), `Documentation/Vragen.md` |
| 7 | Privacy, bewaartermijn en toegankelijkheid | [MAP T7](map/T7-privacy-toegankelijkheid.md) |
| 8 | Deploymentdoel en databasekeuze | [MAP T8](map/T8-deployment-database.md) |
| 9 | ~~Verhaal en ruimtes: decor of schrappen?~~ Besloten: geschrapt | [DEC-004](besluiten/DEC-004-verhaal-schrappen.md) |
| 10 | ~~Spelers individueel met alleen een gebruikersnaam~~ Besloten: individuele spelers | [DEC-005](besluiten/DEC-005-individuele-spelers.md) |

## 12. Bronnen

- `Before the start/Functioneel ontwerp Music Lab Escape Room.docx` — oorspronkelijke functionele ontwerp.
- `Before the start/Intake Gesprek.odt` — intake en Kahoot-inspiratie.
- `Before the start/projectplan Music escape room.yaml` — leidend voor spelvorm, zie [projectplan.md](projectplan.md).
- `Before the start/Mijn Technisch ontwerp.png` en `Technisch ontwerp van AI.png` — wireframes, zie [ontwerp/](ontwerp/README.md).
