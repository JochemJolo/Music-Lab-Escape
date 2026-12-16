# MAP — Music Lab Escape Room

> **Bijgewerkt:** 2026-12-16
> Dit is de index van open beslissingen. De inhoud van een beslissing staat in het ticket, niet hier.

## Bestemming

Een werkende klassikale muziekquiz voor groep 6–8: een leerkracht start een sessie, spelers joinen met een code en een gebruikersnaam, alle spelers krijgen tegelijk dezelfde puzzel (type A, B of C). Zodra iedereen heeft geantwoord, gaat het automatisch verder en volgt de onthulling. Na de laatste puzzel verschijnt "EINDE". Zonder verhaal, ruimtes, sleutels of deuren.

De verdeling tussen projectplan en FO staat in [DEC-002](besluiten/DEC-002-hybride-spelvorm.md); het spelverloop in [DEC-003](besluiten/DEC-003-spelverloop.md); het schrappen van het verhaal in [DEC-004](besluiten/DEC-004-verhaal-schrappen.md); individuele spelers in [DEC-005](besluiten/DEC-005-individuele-spelers.md); de noodrem in [DEC-006](besluiten/DEC-006-geforceerd-doorgaan.md); puzzeltype C in [DEC-007](besluiten/DEC-007-puzzeltype-c.md); de doorgang na de onthulling in [DEC-008](besluiten/DEC-008-volgende-puzzel.md); puzzel A direct in [DEC-009](besluiten/DEC-009-puzzel-a-direct.md); deelname in [DEC-010](besluiten/DEC-010-deelname-regels.md); seed-set en schaal in [DEC-011](besluiten/DEC-011-seed-set-en-schaal.md); geluid door de leerkracht in [DEC-012](besluiten/DEC-012-geluid-door-leerkracht.md); hosten zonder account in [DEC-013](besluiten/DEC-013-geen-account-nodig.md); de tijdelijke placeholder-seed in [DEC-014](besluiten/DEC-014-placeholder-seed.md).

## Frontier (nu)

Open, niet-geclaimd, alle prerequisites opgelost:

| Ticket | Vraag | Type |
| --- | --- | --- |
| [T3](map/T3-realtime-sessiestate.md) | Polling of broadcasting voor de sessiestate, met 30+ spelers? | onderzoek |
| [T6](map/T6-theming-multi-school.md) | Hoe werkt theming voor meerdere scholen? | gesprek |
| [T8](map/T8-deployment-database.md) | Waar en met welke database draait het, met 30+ spelers? | onderzoek |

## Alle tickets

| ID | Vraag | Type | Prerequisites | Status |
| --- | --- | --- | --- | --- |
| T1 | FO of projectplan leidend? | gesprek | — | **beantwoord** (DEC-002) |
| T2 | Interactie en datamodel per puzzeltype | prototype | T1 | **beantwoord** (DEC-007) |
| T3 | Polling of broadcasting voor sessiestate? | onderzoek | T2 | open |
| T4 | Volgorde, onthulling, pogingen, eindscherm | gesprek | — | **beantwoord** (DEC-003) |
| T5 | Scope docent-CRUD en uploads | gesprek | T2 | **beantwoord** (DEC-011) |
| T6 | Theming en meerdere scholen | gesprek | — | open |
| T7 | Privacy, bewaartermijn, toegankelijkheid | gesprek | T8 | geblokkeerd |
| T8 | Deployment en database | onderzoek | — | open |
| T9 | Verhaal en ruimtes | gesprek | — | **beantwoord** (DEC-004) |
| T10 | Vastgelopen sessie: speler antwoordt niet | gesprek | — | **beantwoord** (DEC-006/010) |

## Bekend terrein

Deze dingen zijn al besloten of vastgesteld en hoeven niet opnieuw:

- Stack: Laravel 13, Inertia 3, React 19, TypeScript, Tailwind 4, Fortify.
- Spelvorm: klassikaal en docentgestuurd; alle spelers krijgen tegelijk dezelfde puzzel (DEC-002).
- Spelers: individuen met alleen een **gebruikersnaam**, geen account; uniek binnen de sessie (DEC-005).
- Hosten: **geen account of login nodig**; de host bestuurt zijn sessie met een hostsleutel in een `HttpOnly`-cookie (DEC-013).
- Vraagtypen: A (klik het instrument), B (sleep naar de juiste soort), C (4 fragmenten aan 4 instrumenten, alles goed) (FO §5, DEC-007).
- Contentmodel: puzzel, puzzeloptie, puzzelfragment, puzzelset, poging — **geen** `Room` (DEC-002/007).
- Verloop: automatisch naar de onthulling zodra alle spelers hebben geantwoord; daarna start de leerkracht met "Volgende" de volgende puzzel; één poging; eindscherm "EINDE" (DEC-003/008).
- Puzzel A: één klik is het antwoord, geen "Klaar"; B en C hebben een bevestiging (DEC-009). Alleen de leerkracht speelt het geluid van A af (DEC-012).
- Deelname: geen late join; de leerkracht kan een speler verwijderen (DEC-010).
- Eerste versie: vaste seed-set, geen puzzelbeheer of uploads; minstens 30 spelers per sessie (DEC-011). De tijdelijke testinhoud staat in DEC-014.
- Noodrem: de leerkracht kan geforceerd doorgaan; niet-beantwoord telt als niet goed (DEC-006).
- Geen verhaal, ruimtes, sleutels of deuren (DEC-004).
- Geen open tekstvragen en geen "eigen antwoord"-scherm (DEC-002).
- Geen persoonsgegevens van leerlingen; alleen een gebruikersnaam, geen achternaam (DEC-005).
- UX: een kind uit de bovenbouw moet het zonder uitleg snappen — grote letters, heldere kleuren, één taak per scherm.
- Werken in `music-Lab/`; documentatie in `docs/`.

## Afgewezen scope

Bewust **niet** doen, tenzij een nieuw besluit het terugbrengt:

- Leerlingaccounts of klassenbeheer.
- Een account als voorwaarde om een sessie te hosten (DEC-013).
- Open tekstvragen en vrije antwoorden.
- Spelers die in hun eigen tempo of in vrije volgorde spelen.
- Een verhaallijn, drie ruimtes, sleutels of deuren.
- Tijdsdruk, score of een ranglijst.
- Meerdere gelijktijdige spellen per speler.
- Puzzel-CRUD en uploads in de eerste versie (DEC-011).
- Een mobiele app; het werkt in de browser.
- AI-gegenereerde vragen.

## Buiten beeld (nog niet verkend)

- Offline werking bij wegvallend wifi.
- Toegankelijkheid voor slechtziende leerlingen (wel meenemen in T7).
- Export van resultaten naar een leerlingvolgsysteem.
- Gelokaliseerde versies naast Nederlands.

## Werkwijze

Los één frontier-ticket per keer op. Leg het antwoord en het bewijs in het ticket vast, werk deze kaart bij, en verplaats alleen wat echt een besluit is naar [besluiten/](besluiten/README.md). Een ticket beantwoordt geen vraag namens een mens: vraag het de eigenaar.
