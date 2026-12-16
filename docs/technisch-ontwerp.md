# Technisch ontwerp — Music Lab Escape Room

> **Status:** in opbouw · **Versie:** 0.11 · **Bijgewerkt:** 2026-12-16
> **Leidend voor:** architectuur, domeinmodel, routes, beveiliging, teststrategie
> **Besluit:** [DEC-002](besluiten/DEC-002-hybride-spelvorm.md), [DEC-003](besluiten/DEC-003-spelverloop.md), [DEC-005](besluiten/DEC-005-individuele-spelers.md), [DEC-006](besluiten/DEC-006-geforceerd-doorgaan.md), [DEC-007](besluiten/DEC-007-puzzeltype-c.md), [DEC-008](besluiten/DEC-008-volgende-puzzel.md), [DEC-009](besluiten/DEC-009-puzzel-a-direct.md), [DEC-010](besluiten/DEC-010-deelname-regels.md), [DEC-011](besluiten/DEC-011-seed-set-en-schaal.md), [DEC-012](besluiten/DEC-012-geluid-door-leerkracht.md), [DEC-013](besluiten/DEC-013-geen-account-nodig.md), [DEC-014](besluiten/DEC-014-placeholder-seed.md) — klassikaal, individuele spelers, host zonder account, geen `Room`
> **Bron:** `Before the start/Mijn Technisch ontwerp.png`, `Before the start/Technisch ontwerp van AI.png`, starter kit in `music-Lab/`
>
> Dit document groeit mee met de code. Elk onderdeel dat nog niet is besloten, staat expliciet als **open** gemarkeerd en verwijst naar een ticket in [MAP.md](MAP.md). Vul een open punt niet stilzwijgend in tijdens het bouwen: eerst een besluit in [besluiten/](besluiten/README.md), dan code.

## 1. Uitgangspunten

| Aspect | Keuze | Status |
| --- | --- | --- |
| Taal/framework | Laravel 13 (PHP 8.4) | Vast (starter kit) |
| Frontend | Inertia 3 + React 19 + TypeScript | Vast (starter kit) |
| Styling | Tailwind 4 + Radix-componenten | Vast (starter kit) |
| Auth | Laravel Fortify (aanwezig, **niet nodig voor het spel**) | Aanwezig, optioneel — DEC-013 |
| Router/typing | Wayfinder | Vast (starter kit) |
| Database | SQLite lokaal; productie nader te bepalen | **Open** — MAP T8 |
| Realtime | Polling of broadcasting | **Open** — MAP T3 |
| Bestandsopslag | Vaste mediabestanden met de app meegeleverd (seed) | **Vast** — DEC-011 |
| Meerdere scholen | White-label theming | **Open** — MAP T6 |

Uitgangspunt is de bestaande starter kit: geen extra framework, geen state-managementbibliotheek en geen API-laag tenzij een besluit dat rechtvaardigt. Inertia-props zijn het contract tussen Laravel en React.

## 2. Context en architectuur

```text
Browser (leerkracht / speler)
        │  HTTP + Inertia
        ▼
Laravel routes → controllers → form requests → policies
        │                         │
        │                         ├── domeinservices (spelregels)
        │                         └── Eloquent-modellen (opslag)
        ▼
Inertia-props → React-pagina's (resources/js/pages)
```

- **Controllers** blijven dun: valideren, autoriseren, één domeinservice aanroepen, props teruggeven.
- **Spelregels** (is een antwoord goed, is de onthulling geweest, welke puzzel volgt) horen in een aparte laag, niet in React en niet in de controller. Zie [§5](#5-domeinmodel-concept).
- **React** toont alleen wat de server heeft bepaald. De client berekent geen score en kent het juiste antwoord niet voordat de server antwoordt.
- **Twee oppervlakken:** het spelersscherm (spelen) en het leerkrachtenscherm (hosten, onthullen). Ze delen hetzelfde sessiedomein maar hebben verschillende routes en policies.

## 3. Rollen en autorisatie

| Rol | Herkomst | Mag |
| --- | --- | --- |
| Leerkracht | Iedereen die een sessie start; **geen account** (DEC-013) | Sessie starten, puzzelset kiezen, spel starten, geluid van type A afspelen, geforceerd doorgaan, volgende puzzel starten, speler verwijderen, klasstatistiek zien |
| Speler | Anoniem, via sessiecode + gebruikersnaam | Meedoen aan één sessie, één antwoord per puzzel insturen, onthulling en eindscherm zien |
| Bezoeker | Niet ingelogd, geen sessie | Startscherm, code invullen, sessie starten |

Regels:

- Een speler is **geen** `User`. Er komen geen leerlingaccounts en geen persoonsgegevens.
- Een speler heeft alleen een **gebruikersnaam**; binnen een sessie is die uniek (DEC-005).
- Een speler krijgt een eigen, onraadbare deelname-token in de PHP-sessie of een signed cookie; de sessiecode is om mee te doen, niet om mee te authenticeren.
- Elke schrijfactie van een speler controleert: hoort deze speler bij deze sessie, is het spel gestart, is deze puzzel nu aan de beurt, heeft hij nog geen poging gedaan?
- De leerkracht heeft **geen** account. Hostacties controleren de **hostsleutel** van de sessie (DEC-013), niet `auth()->id()`. Zonder sleutel: 403.
- De hostsleutel zit in een `HttpOnly`-cookie met pad `/host`, `SameSite=Lax` en in productie `Secure`; nooit in de URL, de props of een spelersroute.
- Rate limiting op het invoeren van sessiecodes, op antwoorden én op het aanmaken van sessies, om codes te raden en spam te voorkomen. Concreet: `POST /join` 120 per minuut per IP; `POST /play/answer` 60 per minuut per browsersessie (PHP-sessie-ID); `POST /host/sessions` 10 per minuut per IP, met een Nederlandse melding.

## 4. Routes (concept)

| Methode | Pad | Actor | Doel |
| --- | --- | --- | --- |
| GET | `/` | bezoeker | Startscherm |
| GET | `/join` | bezoeker | Codescherm |
| POST | `/join` | bezoeker | Sessiecode + gebruikersnaam valideren |
| GET | `/play/wait` | speler | Wachtkamer |
| GET | `/play` | speler | Huidige puzzel of onthulling |
| POST | `/play/answer` | speler | Eén antwoord insturen |
| GET | `/play/fragments/{fragment}/audio` | speler | Audio van een fragment van de huidige type C-puzzel (DEC-012) |
| GET | `/play/result` | speler | Eindscherm met "EINDE" |
| GET | `/host/sessions/create` | bezoeker | Puzzelsetkeuze; sessie aanmaken |
| POST | `/host/sessions` | bezoeker | Sessie aanmaken met de seed-set; hostsleutel zetten |
| GET | `/host/sessions/{session}` | leerkracht | Sessiescherm met code, spelers en klasstatistiek |
| POST | `/host/sessions/{session}/start` | leerkracht | Spel starten |
| POST | `/host/sessions/{session}/reveal` | leerkracht | Geforceerd doorgaan naar de onthulling (DEC-006) |
| POST | `/host/sessions/{session}/next` | leerkracht | Volgende puzzel of, na de laatste, het eindscherm (DEC-008) |
| GET | `/host/sessions/{session}/audio` | leerkracht | Audio van de huidige type A-puzzel streamen (DEC-012) |
| DELETE | `/host/sessions/{session}/players/{player}` | leerkracht | Speler verwijderen (DEC-010) |
| — | `/host/puzzles` | leerkracht | **Vervalt in v1** — vaste seed-set (DEC-011) |

De definitieve paden, route-namen en Inertia-props worden per slice vastgelegd in de spec. Deze tabel is een richting, geen contract.

Daarnaast bevat de starterkit de optionele auth- en settingsroutes (`/dashboard`, `/settings`, login/registratie, verificatie). Die horen **niet** bij het spel: de hostroutes staan bewust zonder login open (DEC-013).

**Geïmplementeerd in SPEC-006:** `GET /host/sessions/create`, `POST /host/sessions` (rate-limited), `GET /host/sessions/{session}`, `POST /host/sessions/{session}/start`, `GET /host/sessions/{session}/audio` en `DELETE /host/sessions/{session}/players/{player}`. De route om een sessie aan te maken is openbaar maar rate-limited; de overige sessieroutes controleren de hostsleutel-cookie.

**Geïmplementeerd in SPEC-002/003 (type A):** `GET /play` en `POST /play/answer` (rate-limited). `/play` toont alleen de huidige puzzel; `/play/answer` bewaart één poging en stuurt naar `/play/wait`. De request heeft voor A en B de vorm `{ answer: { option_id } }`.

**Geïmplementeerd in SPEC-002 (type B en C):** type B gebruikt dezelfde `POST /play/answer` met `{ answer: { option_id } }`; de opties zijn de soortvakken. Type C stuurt `{ answer: { pairs: [{ fragment_id, option_id }, …] } }` met vier paren en heeft per fragment een eigen `GET /play/fragments/{fragment}/audio`. `Attempt.answer` bewaart alleen de vorm zonder wrapper (`{ option_id }` of `{ pairs: [...] }`). De fragment-audioroute controleert dat de speler meedoet, dat de sessie in `question` staat en dat het fragment bij de huidige type C-puzzel hoort; een gast of een fragment van een andere puzzel krijgt 403/404. Type A-audio blijft uitsluitend via de hostroute lopen.

**Geïmplementeerd in SPEC-004:** `POST /host/sessions/{session}/reveal` (**Doorgaan**) en `POST /host/sessions/{session}/next` (**Volgende**). De spelerskant toont in `revealed` de onthulling op `/play`; het hostscherm toont dan het juiste antwoord en de klasstatistiek.

**Geïmplementeerd in SPEC-005:** `GET /play/result` toont het eindscherm met alleen **"EINDE"**. In een `finished`-sessie sturen `/play` en `/play/wait` daarheen, en het hostscherm toont hetzelfde component. De host-`Volgende` stuurt na de actie altijd expliciet naar het sessiescherm (`850f535`), ook zonder bruikbare `Referer`.

De hostroutes staan **niet** achter de auth-middleware (DEC-013). Elke route met `{session}` controleert de hostsleutel uit de cookie; de route om een sessie aan te maken is openbaar maar rate-limited. De spelersroutes gebruiken het deelname-token, niet de hostsleutel.

## 5. Domeinmodel (concept)

> **Na DEC-002/003/005/008:** geen `Room`, geen ruimtevoortgang, geen sleutels of deuren. De sessie heeft één gedeelde positie en fase; alle spelers zien dezelfde puzzel. De sessie gaat automatisch naar de onthulling zodra elke speler heeft geantwoord, of eerder als de leerkracht forceert (DEC-006); de leerkracht start daarna de volgende puzzel (DEC-008).

```text
Session 1──* Player
Session 1──1 PuzzleSet        (gekozen bij het starten)
PuzzleSet 1──* Puzzle         (met een vaste volgorde)
Puzzle 1──* PuzzleOption      (A/B: antwoordopties; C: de 4 instrumenten)
Puzzle 1──* PuzzleFragment    (alleen type C: de 4 audiofragmenten)
Player 1──* Attempt
Puzzle 1──* Attempt
```

| Entiteit | Kernvelden | Opmerking |
| --- | --- | --- |
| `Session` | code, status, started_at, finished_at, host_token_hash, puzzle_set_id, current_puzzle_id, phase | Status: `waiting`, `playing`, `finished`. Fase: `question`, `revealed`. Geen `user_id`: de host is een gast met een hostsleutel (DEC-013) |
| `Player` | naam, name_key, session_id, token_hash, joined_at, removed_at | Alleen een gebruikersnaam; **uniek binnen de sessie** (DEC-005). `name_key` maakt de vergelijking hoofdletterongevoelig; het token wordt gehasht opgeslagen. Verwijderen is zacht: `removed_at` (DEC-010) |
| `Puzzle` | type (`A`/`B`/`C`), vraag, audio, afbeelding, puzzle_set_id, volgorde | Type bepaalt de UI. `audio_path` en `image_path` zijn relatief aan `resources/audio` en `resources/img`; de client levert nooit een pad aan |
| `PuzzleOption` | puzzle_id, label, afbeelding, is_correct, volgorde | A en B: antwoordopties met één juiste. C: de vier instrumenten; welk fragment erbij hoort staat in `PuzzleFragment.correct_option_id` |
| `PuzzleFragment` | puzzle_id, audio_path, correct_option_id, positie | **Alleen type C** (DEC-007). `correct_option_id` wijst naar het instrument van dat fragment |
| `Attempt` | player_id, puzzle_id, answer (JSON), is_correct, created_at | **Eén per speler per puzzel**; unieke index op (`player_id`, `puzzle_id`) |
| `PuzzleSet` | naam, omschrijving | Gekozen op het puzzelsetkeuzescherm; in v1 gevuld door de seed (DEC-011, DEC-014) |

**Type C (DEC-007):** precies 4 fragmenten en 4 instrumenten; elk fragment hoort bij precies één instrument. De puzzel is pas goed als **alle vier** de koppelingen kloppen; er is geen deelscore. Het antwoord wordt opgeslagen als vier `fragment_id` → `option_id`-paren.

In de code heet het sessiemodel `GameSession` met tabel `game_sessions`, omdat Laravel de tabelnaam `sessions` al gebruikt voor de PHP-sessies. Het domeinbegrip blijft **sessie**.

Gebouwd in SPEC-001/006, SPEC-002/003 (type A, B en C), SPEC-004 en SPEC-005: `GameSession`, `Player`, `PuzzleSet`, `Puzzle`, `PuzzleOption`, `PuzzleFragment` en `Attempt`. De eerste puzzel van de set wordt bij de start aangewezen; de sessie houdt met `current_puzzle_id` en `phase` één gedeelde positie bij. Een `Attempt` bewaart het antwoord als JSON en `is_correct`; de unieke index op (`player_id`, `puzzle_id`) dwingt één poging af. De fase-overgangen en de volledigheidcheck staan in `GameFlowService`; de inzending en beoordeling in `PuzzleAnswerService`. `HostSessionService::start` weigert een set met een puzzel die niet compleet is: A met 2–4 opties en één juiste, B met minstens 2 soortvakken en één juiste, C met precies 4 instrumenten en 4 fragmenten met niet-lege `audio_path`, geldige `correct_option_id` en unieke koppelingen (een permutatie).

Regels die in de domeinlaag horen:

- Bij **type A** bevatten de spelersprops geen audiobestand of pad; alleen de hostroute mag de audio streamen (DEC-012).
- Bij **type B** zijn de opties de soortvakken en is het instrument zelf geen `PuzzleOption`; de placeholder zet de instrumentnaam in `question`, echte content kan `image_path` gebruiken. Het antwoord is één `option_id`, net als bij A.
- Bij **type C** spelen spelers de vier fragmenten zelf af; die audio is bewust wel via het spelersscherm bereikbaar.
- Een poging wordt altijd server-side beoordeeld; het juiste antwoord gaat niet mee naar de client vóór de onthulling.
- De **hostsleutel** (`Session.host_token_hash`) is een onraadbare waarde; de database bewaart een hash, de browser van de host het origineel in een `HttpOnly`-cookie. De sleutel staat nooit in props, URL's of spelersroutes (DEC-013).
- Een speler heeft **maximaal één poging per puzzel**. Na insturen staat het antwoord vast.
- De **laatste** ingestuurde poging van de **actieve** spelers triggert de onthulling: fase `question` → `revealed`. De leerkracht kan dezelfde overgang forceren met de knop "Doorgaan" (DEC-006). Geen timer.
- De onthulling blijft staan tot de leerkracht **"Volgende"** drukt; die zet de sessie naar de volgende puzzel en fase `question` (DEC-008).
- Na de onthulling worden nieuwe inzendingen **geweigerd**, ook van spelers die nog niet hadden geantwoord.
- De **sessie** bepaalt welke puzzel aan de beurt is en in welke fase hij verkeert.
- Alle spelers lezen dezelfde sessiepositie; er is geen voortgang per speler door de puzzels.
- Een speler kan niet naar een andere puzzel dan de sessiepositie.
- Na de laatste onthulling brengt **"Volgende"** de sessie naar `finished` en toont het eindscherm **"EINDE"**.
- Een verwijderde speler (`removed_at` gezet) telt niet mee in de sessie of de statistiek en kan niet meer antwoorden (DEC-010).
- Joinen kan alleen in de fase `waiting`; daarna wordt een nieuwe speler geweigerd (DEC-010).
- Herladen van het spelersscherm herstelt de deelname via het token en toont de huidige positie en fase.

## 6. Sessie- en spelstate

Twee kandidaten:

1. **Polling** — het spelersscherm vraagt elke paar seconden de huidige staat op. Simpel, werkt overal, geen extra infrastructuur.
2. **Broadcasting** — Laravel Echo/WebSockets duwt updates. Sneller, maar vraagt een blijvende verbinding en extra configuratie.

Voor een klaslokaal is polling waarschijnlijk genoeg, maar sinds DEC-005 speelt elk kind op een eigen scherm en eist DEC-011 **minstens 30 spelers** per sessie, met ruimte voor meer. Dat verandert de belasting: 30+ spelers pollen tegelijk. Meet dit voordat je kiest. Na DEC-002 is de gedeelde staat klein (positie + fase), dus dat versterkt de voorkeur voor polling. Dit is **niet besloten**: zie MAP T3. Leg de keuze vast met een meting of een expliciet besluit, niet met een gevoel.

De spelstate zelf is in beide gevallen leidend in de database. Realtime is alleen transport, nooit de bron van waarheid. In de huidige implementatie verversen het hostscherm en de spelersschermen alleen op knopdruk (**Vernieuwen**); er is nog geen polling of broadcasting gebouwd.

## 7. Opslag en media

- **Eerste versie:** geen uploads. Puzzels en media worden met de applicatie meegeleverd en gezaaid (DEC-011). De tijdelijke inhoud staat in [DEC-014](besluiten/DEC-014-placeholder-seed.md).
- Type A-audio staat in `resources/audio/` (niet in `public/`) en wordt alleen via de hostroute gestreamd (DEC-012). De seed bewaart een pad relatief aan die map; `PuzzleAudioService` controleert met `realpath` dat het bestand binnen de map blijft.
- Type C heeft per puzzel vier audiofragmenten (`PuzzleFragment`); die horen bij de seed.
- Bestandsnamen en paden zijn vast en door de ontwikkelaar bepaald; de client levert nooit een pad of bestandsnaam aan.
- Uploads, formaatvalidatie en opslagbeleid komen pas met SPEC-010 (uitgesteld).

## 8. Beveiliging en privacy

- Geen persoonsgegevens van leerlingen; alleen een **gebruikersnaam** (voornaam of nicknaam, geen achternaam).
- Een gebruikersnaam is uniek binnen een sessie; een dubbele naam wordt geweigerd met een duidelijke melding.
- De leerkracht kan een speler verwijderen, ook tijdens het spel; die telt daarna niet meer mee (DEC-010).
- Sessiecodes zijn kort genoeg om over te typen en lang genoeg om niet te raden; rate limiting op `/join`.
- Sessies aanmaken is rate-limited (10 per minuut per IP, met een Nederlandse melding); een gast-host hoeft niet in te loggen (DEC-013).
- De hostsleutel is een geheim in een `HttpOnly`-cookie met pad `/host`; controleer hem bij elke hostactie en geef zonder sleutel 403. Een andere browser kan de sessie niet besturen, ook niet met de sessiecode.
- Concrete cookie: naam `host_token`, pad `/host`, `HttpOnly`, `SameSite=Lax`, levensduur zeven dagen en in productie `Secure`. De database bewaart alleen `hash('sha256', $token)`.
- CSRF via de standaard Laravel-middleware; geen custom token in JavaScript.
- Geen uploads in v1 (DEC-011); mediabestanden komen met de seed mee.
- Autorisatie via policies of expliciete checks, niet via verstopte knoppen in de UI.
- Audio van type A is alleen via de hostroute bereikbaar; spelers krijgen geen pad (DEC-012). Audio van type C is bewust wel voor spelers bereikbaar.
- Resultaten zijn alleen zichtbaar voor de host van die sessie.
- Bewaartermijn van sessies en resultaten: **open**, MAP T7.

## 9. Teststrategie

| Laag | Wat | Waar |
| --- | --- | --- |
| Unit | Spelregels: antwoord goed/fout, sessiepositie, onthulling, volgende puzzel | PHPUnit, geen database nodig waar mogelijk |
| Feature | Join-flow, antwoord insturen, autorisatie, host-acties | PHPUnit + `RefreshDatabase` |
| Frontend | Types en componentgedrag | `npm run types:check`, gerichte tests |
| Handmatig | Echte klaslokaalflow met leerkracht en kinderen | `docs/spec/` acceptatiecriteria |

Uitgangspunt: elke spelregel heeft een test die faalt als de regel wordt omgedraaid. Een test die alleen de happy path herhaalt, telt niet als bewijs.

## 10. Kwaliteitspoorten

```powershell
cd music-Lab
composer test        # Pint check + PHPStan + PHPUnit
npm run check        # frontend checks
npm run types:check  # TypeScript
```

Deze commando's staan ook in `AGENTS.md` en in de skill `session-finish`. Verlaag een poort niet stilzwijgend (geen overgeslagen tests, geen `@ts-ignore`, geen verlaagde PHPStan-level) zonder besluit.

## 11. Deployment

**Open** — MAP T8. Nodig om te beslissen: doelomgeving, database, opslag, of media op dezelfde server blijven, en hoe de app bij meerdere scholen wordt uitgerold.

## 12. Wat hier nog in moet

- Definitief ERD met kolommen, indexen en relaties.
- Route- en prop-contract per scherm.
- Keuze polling vs. broadcasting, met onderbouwing.
- Themingmodel voor meerdere scholen (logo, kleuren, naam).
- Upload- en mediabeleid.
- Bewaartermijn en privacyverklaring.
- Deployment- en back-upaanpak.
