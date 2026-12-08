# DEC-005 — Spelers zijn individuen met een gebruikersnaam, zonder account

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T2](../map/T2-puzzeltypen-datamodel.md), [T7](../map/T7-privacy-toegankelijkheid.md), SPEC-001, DEC-002, DEC-003
- **Vervangen door:** —

## Context

Het FO ging uit van groepjes van twee tot vier kinderen achter één scherm. DEC-003 gebruikte daardoor "groepje" als de eenheid die moet antwoorden. De eigenaar kiest individuele spelers.

## Besluit

**Decision:**

1. Elk kind speelt **voor zichzelf**, op een eigen scherm.
2. Een speler heeft alleen een **gebruikersnaam** nodig. Geen account, geen wachtwoord, geen e-mailadres.
3. De join-flow is: **sessiecode + gebruikersnaam**.
4. Binnen één sessie is de gebruikersnaam **uniek**. Een dubbele naam wordt geweigerd met een duidelijke melding.
5. Er is geen groepje, team of groepsnaam meer in het model of de UI.
6. "Alle deelnemers hebben geantwoord" betekent: **alle spelers** in de sessie.

## Gevolgen

- `Team` vervalt. Daarvoor in de plaats komt `Player` met `session_id`, `naam`, `token`, `joined_at`.
- `Attempt.player_id` in plaats van `team_id`; nog steeds één poging per speler per puzzel.
- Deelname herstelt via een token in de sessie of een signed cookie. Op een ander apparaat begint het kind als **nieuwe** speler.
- De klasstatistiek telt **spelers**, niet groepjes: "hoeveel spelers hadden het goed".
- De FO-beschrijving van groepjes (twee tot vier achter één scherm) vervalt.
- De belasting per sessie is hoger: een klas kan **30 of meer spelers** hebben in plaats van 8 groepjes (DEC-011). Dat weegt mee in [T3](../map/T3-realtime-sessiestate.md) en [T8](../map/T8-deployment-database.md).

## Privacy

Een gebruikersnaam is geen account, maar kan een echte naam zijn. Daarom:

- Voornaam of nicknaam, **geen achternaam**.
- Geen e-mailadres, geboortedatum of leerlingnummer vragen.
- De leerkracht moet een speler kunnen verwijderen.
- Geen resultaten per kind bewaren langer dan nodig: zie [T7](../map/T7-privacy-toegankelijkheid.md).

## Bewijs

Acceptatiecriteria in SPEC-001 (join met code + unieke gebruikersnaam) en SPEC-003 (één poging per speler). Een test met twee spelers met dezelfde naam.
