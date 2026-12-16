# DEC-013 — Een sessie starten kan zonder account

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** SPEC-006, SPEC-007, [DEC-011](DEC-011-seed-set-en-schaal.md), [DEC-012](DEC-012-geluid-door-leerkracht.md), TO §3–§5
- **Vervangen door:** —

## Context

SPEC-006 ging ervan uit dat de leerkracht een `User` is en dat de hostroutes achter de login zitten. De eigenaar wil dat een leerkracht **direct een sessie kan starten**, zonder account. Een niet-ingelogde host krijgt alleen de vaste, meegeleverde vragen.

## Besluit

**Decision:**

1. Voor het **starten en besturen** van een sessie is **geen account en geen login** nodig.
2. De hostroutes zijn **niet** achter de auth-middleware. Een gast-host krijgt de **vaste seed-set** (DEC-011); er is in v1 geen andere content en geen puzzelbeheer.
3. De host wordt geïdentificeerd met een **onraadbare hostsleutel**. Die ontstaat bij het aanmaken van de sessie en wordt alleen in de browser van de host bewaard, in een `HttpOnly`-cookie met pad `/host`.
4. Elke hostactie — starten, doorgaan, volgende, geluid afspelen, speler verwijderen — controleert die sleutel. Zonder sleutel geeft de server **403**, ook als de sessiecode bekend is.
5. Spelers krijgen de hostsleutel nooit; die staat niet in de props en niet in een spelersroute.
6. De koppeling `Session.user_id` vervalt. Een sessie hoort bij een hostsleutel, niet bij een `User`.
7. Het aanmaken van sessies is **rate-limited** om spam te voorkomen.
8. De bestaande auth-pagina's van de starterkit blijven staan, maar zijn **geen onderdeel van het spel**. Inloggen is optioneel en levert geen extra spellfuncties.
9. **SPEC-007 (Inloggen)** vervalt voor de eerste versie.

## Gevolgen

- De startflow werkt op elke schoolcomputer zonder accounts, wachtwoorden of e-mailadressen.
- De host kan alleen zijn eigen sessie besturen; een andere browser zonder de sleutel niet.
- De hostsleutel is een **sessiecookie**: wie zijn browsergegevens wist of de browser sluit, kan die sessie niet meer besturen en start een nieuwe. Dat is bewust: er is geen herstelmechanisme met een extra wachtwoord of e-mail.
- De host ziet geen accountnaam of profiel; het spel heeft geen `User` nodig.
- De beveiliging leunt op een geheim in een cookie, niet op een wachtwoord. Daarom: `HttpOnly`, `SameSite=Lax`, in productie `Secure`, en nooit in URL's of props.
- Sessies bevatten nog steeds geen persoonsgegevens van leerlingen.

## Bewijs

Acceptatiecriteria in SPEC-006: een niet-ingelogde bezoeker kan een sessie aanmaken en starten; de host kan zijn sessie herladen via de cookie; een tweede browser zonder de sleutel krijgt 403 op elke hostactie, ook met de juiste sessiecode; de sleutel staat niet in de spelersprops. Feature-tests: `HostSessionTest::test_guest_can_create_a_session_with_a_puzzle_set_and_receives_a_host_cookie`, `test_host_screen_and_actions_require_the_host_cookie` en `test_reloading_the_host_screen_keeps_the_same_session`; de spelerskant (deelname-token, geen hostsleutel) is gedekt in `JoinSessionTest` en `RevealTest`.
