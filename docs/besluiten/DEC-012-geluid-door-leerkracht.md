# DEC-012 — Geluid bij puzzel A speelt alleen de leerkracht af

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** FO §5, [T2](../map/T2-puzzeltypen-datamodel.md), [DEC-009](DEC-009-puzzel-a-direct.md), [DEC-013](DEC-013-geen-account-nodig.md), SPEC-002
- **Vervangen door:** —

## Context

FO §5 liet de speler bij puzzel A het geluidsfragment zelf starten en herhalen. In een klassikale quiz is het fragment beter centraal te bedienen: één geluid voor de hele klas, geen verschil in tempo en geen geklik door elkaar.

## Besluit

**Decision:**

1. Bij **puzzel A** kan **alleen de leerkracht** het geluidsfragment starten en opnieuw starten.
2. De leerkracht doet dat op het sessiescherm met een knop **"Speel geluid"**; opnieuw afspelen is toegestaan.
3. Het spelersscherm bevat **geen** afspeelknop en **geen** audio-URL voor type A. Spelers horen het fragment via de luidsprekers in de klas.
4. De audio van type A wordt via een **alleen-voor-de-host** route geserveerd, niet als publiek bestand.
5. De leerkracht ziet bij het afspelen **niet** het juiste antwoord.

## Gevolgen

- De spelersprops voor type A bevatten alleen de afbeeldingen en het puzzel-ID, geen audiobestand of pad.
- De hostroute controleert de **hostsleutel** van de sessie (DEC-013); een speler of bezoeker zonder sleutel krijgt 403.
- De klas hoort één fragment op hetzelfde moment; de leerkracht bepaalt wanneer.
- **Type C blijft ongewijzigd:** daar spelen spelers de vier fragmenten zelf af, anders is de koppelpuzzel niet speelbaar. Wil de eigenaar dat ook door de leerkracht laten bedienen, dan is dat een nieuw besluit.
- De audio van type C blijft via het spelersscherm bereikbaar; die is geen geheim.

## Bewijs

Acceptatiecriteria in SPEC-002: het spelersscherm van type A heeft geen audio-element en geen audiobestand in de props; de host kan afspelen en herhalen; een speler die de host-audioroute opvraagt krijgt 403. Feature-tests: `HostSessionTest::test_type_a_audio_is_playable_by_the_host_only`, `test_audio_is_not_available_for_a_puzzle_without_audio`, `test_host_screen_and_actions_require_the_host_cookie` en de prop-controle in `PlayPuzzleTest::test_player_sees_only_the_current_type_a_puzzle_without_the_answer_or_audio`.
