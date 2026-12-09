# SPEC-001 — Binnenkomen: code + gebruikersnaam, wachtkamer

- **Status:** vastgesteld
- **Actor:** speler
- **Schermen:** SCR-01, SCR-03, SCR-04
- **Eis in:** projectplan §1, [DEC-005](../besluiten/DEC-005-individuele-spelers.md), [DEC-010](../besluiten/DEC-010-deelname-regels.md), [DEC-013](../besluiten/DEC-013-geen-account-nodig.md), FO §3
- **Gerelateerd:** DEC-003, MAP T7

## Doel

Een kind komt met alleen een sessiecode en een zelfgekozen gebruikersnaam in de sessie, zonder account, en wacht tot de leerkracht start. Herladen mag de deelname niet verliezen.

## Buiten scope

- Inloggen en accounts: **niet nodig** (DEC-013); SPEC-007 vervalt.
- Een sessie aanmaken (SPEC-006).
- Antwoorden insturen (SPEC-003).
- Resultaten of statistiek.
- E-mail, wachtwoord, achternaam of andere persoonsgegevens.

## Acceptatiecriteria

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | Het startscherm toont de ingangen **Sessie starten** en **Code invullen**; inloggen is optioneel en geen voorwaarde om te spelen of te hosten (DEC-013). | Handmatige controle op SCR-01 |
| AC-2 | Het codescherm vraagt om een sessiecode en een gebruikersnaam; beide velden hebben een zichtbaar label. | Handmatige controle op SCR-03 |
| AC-3 | Een onbekende of gesloten sessiecode wordt geweigerd met een Nederlandse melding; er wordt geen speler aangemaakt. | Feature-test |
| AC-4 | Een lege of te lange gebruikersnaam wordt geweigerd met een Nederlandse melding. | Feature-test met randwaarden |
| AC-5 | Een gebruikersnaam die al in dezelfde sessie bestaat, wordt geweigerd; de melding zegt dat de naam al in gebruik is. | Feature-test met twee keer dezelfde naam |
| AC-6 | Bij een geldige combinatie ontstaat precies één speler in die sessie, met een deelname-token. | Feature-test |
| AC-7 | Joinen kan alleen zolang de sessie in `waiting` staat; na de start wordt een nieuwe speler geweigerd met een Nederlandse melding. | Feature-test |
| AC-8 | Na deelname toont de wachtkamer de gekozen gebruikersnaam en de tekst dat je wacht tot de leerkracht start. | Handmatige controle op SCR-04 |
| AC-9 | Na herladen van de wachtkamer blijft dezelfde speler in dezelfde sessie; er komt geen tweede speler bij. | Feature-test |
| AC-10 | De gebruikersnaam is zichtbaar voor de leerkracht op het sessiescherm. | Feature-test / SPEC-006 |

## Randgevallen

- **Sessie nog niet gestart:** wachtkamer.
- **Sessie al gestart of afgelopen:** join wordt geweigerd met een Nederlandse melding; late join bestaat niet (DEC-010).
- **Dubbel verzenden van het joinformulier:** er ontstaat nooit meer dan één speler per token.
- **Naam met alleen spaties:** wordt geweigerd.
- **Ander apparaat:** begint als een nieuwe speler; het token is niet overdraagbaar.

## Ontwerp

- [SCR-01, SCR-03, SCR-04](../ontwerp/README.md#schermregister)
- [TO §3 Rollen en autorisatie](../technisch-ontwerp.md#3-rollen-en-autorisatie)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)

## Implementatie (2026-12-09)

- Routes: `GET /join`, `POST /join` (rate-limited) en `GET /play/wait`.
- Domein: `GameSession` en `Player`; het deelname-token staat in de PHP-sessie, de database bewaart alleen de hash. Unieke namen zijn hoofdletterongevoelig via `name_key`.
- Tests: `tests/Feature/JoinSessionTest.php`.
- AC-10: de gebruikersnaam staat in het spelersrecord. Het hostscherm dat hem toont hoort bij SPEC-006.

## Open punten

- Bewaartermijn van de gebruikersnaam: [T7](../map/T7-privacy-toegankelijkheid.md).
