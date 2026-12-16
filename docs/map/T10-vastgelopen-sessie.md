# T10 — Vastgelopen sessie: een speler antwoordt niet

- **Type:** menselijk gesprek
- **Status:** beantwoord
- **Eigenaar:** eigenaar/opdrachtgever
- **Prerequisites:** —
- **Gerelateerd:** [DEC-006](../besluiten/DEC-006-geforceerd-doorgaan.md), [DEC-010](../besluiten/DEC-010-deelname-regels.md), DEC-003, DEC-005

## Vraag

DEC-003 laat de sessie automatisch naar de onthulling gaan zodra **elke speler** heeft geantwoord. Wat gebeurt er als een kind wegvalt, de verbinding verliest, te laat binnenkomt of gewoon niet antwoordt?

## Antwoord

Vastgelegd in DEC-006 en DEC-010:

1. De leerkracht heeft een knop **"Doorgaan"**. Die is zichtbaar zolang niet iedereen heeft geantwoord en forceert de onthulling.
2. Niet-beantwoorde spelers tellen als niet goed.
3. Late inzendingen na de onthulling worden geweigerd.
4. **Late join is niet toegestaan**: joinen kan alleen in de wachtfase. Na de start wordt een nieuwe speler geweigerd.
5. De leerkracht **kan een speler verwijderen**, ook tijdens het spel. Die speler telt daarna niet meer mee in de statistiek en zijn token is ongeldig.
6. Er is geen timer en geen automatische timeout.

## Bewijs

DEC-006 en DEC-010 + acceptatiecriteria in SPEC-001, SPEC-004 en SPEC-006. Feature-tests: `RevealTest::test_removing_the_last_unanswered_player_triggers_the_reveal` (twee spelers: één antwoordt, de andere wordt verwijderd waarna de onthulling start), `RevealTest::test_unanswered_players_count_as_not_correct_and_removed_players_do_not_count` en `HostSessionTest::test_player_cannot_join_after_the_host_started_the_game`.
