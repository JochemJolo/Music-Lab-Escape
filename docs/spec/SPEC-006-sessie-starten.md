# SPEC-006 — Sessie starten als host

- **Status:** in review
- **Actor:** leerkracht
- **Schermen:** SCR-02, SCR-05, SCR-06
- **Eis in:** projectplan §1, [DEC-002](../besluiten/DEC-002-hybride-spelvorm.md), [DEC-010](../besluiten/DEC-010-deelname-regels.md), [DEC-011](../besluiten/DEC-011-seed-set-en-schaal.md)
- **Gerelateerd:** SPEC-001, SPEC-007, DEC-003, DEC-006

## Doel

De leerkracht maakt een sessie met de meegeleverde puzzelset, ziet de sessiecode en de binnengekomen spelers, kan een speler verwijderen en start het spel. Alleen de host van die sessie mag dat.

## Buiten scope

- Inloggen zelf (SPEC-007).
- Puzzels of media beheren: **uitgesteld** (DEC-011, SPEC-010).
- Voortgangs- of resultatenschermen (vervallen, DEC-003).
- Meerdere gelijktijdige sessies per leerkracht.

## Acceptatiecriteria

| # | Criterium | Bewijs |
| --- | --- | --- |
| AC-1 | Een niet-ingelogde bezoeker wordt bij de hostroutes naar het inlogscherm gestuurd. | Feature-test |
| AC-2 | De leerkracht kiest de meegeleverde puzzelset en maakt daarmee één sessie aan; de sessie hoort bij die `User`. | Feature-test |
| AC-3 | De sessiecode is kort genoeg om over te typen, uniek onder actieve sessies en niet voorspelbaar op basis van het aantal sessies. | Feature-test + code-inspectie |
| AC-4 | Het sessiescherm toont de code groot, het aantal **actieve** spelers en de lijst met gebruikersnamen; dat blijft bruikbaar bij 30 of meer spelers (DEC-011). | Handmatige controle op SCR-06 |
| AC-5 | Een andere leerkracht kan de sessie niet openen, wijzigen of starten (403). | Feature-test |
| AC-6 | **Start spel** is beschikbaar zodra er minstens één actieve speler is en de sessie nog niet gestart is. | Feature-test |
| AC-7 | Bij start gaat de sessie naar `playing`, wijst de eerste puzzel van de set aan en zet de fase op `question`. | Feature-test |
| AC-8 | Na de start kan dezelfde sessie niet nog eens gestart worden; de knop verdwijnt en de server weigert een tweede start. | Feature-test |
| AC-9 | De leerkracht kan een speler verwijderen, ook tijdens het spel; na bevestiging verdwijnt de speler uit de lijst, telt hij niet meer mee in de statistiek en werkt zijn token niet meer (DEC-010). | Feature-test + handmatige controle |
| AC-10 | Een speler die na de start wil joinen, wordt geweigerd met een Nederlandse melding; late join bestaat niet (DEC-010). | Feature-test |
| AC-11 | Een puzzelset zonder puzzels kan niet worden gestart; de leerkracht ziet een Nederlandse melding. | Feature-test |

## Randgevallen

- **Geen spelers:** starten is niet mogelijk; de knop is uitgeschakeld met uitleg.
- **Laatste speler verwijderd vóór de start:** starten kan niet meer; het scherm legt uit dat er minstens één speler nodig is.
- **Speler verwijderen tijdens de vraag:** als daarmee iedereen heeft geantwoord, gaat de sessie naar de onthulling (SPEC-004).
- **Code botst:** de server genereert opnieuw tot de code uniek is.
- **Puzzelset ontbreekt of is leeg:** de sessie kan niet starten en toont een melding.
- **Dubbelklik op Start:** de tweede request wordt geweigerd; de sessie start één keer.

## Ontwerp

- [SCR-02, SCR-05, SCR-06](../ontwerp/README.md#schermregister)
- [TO §4 Routes](../technisch-ontwerp.md#4-routes-concept)
- [TO §5 Domeinmodel](../technisch-ontwerp.md#5-domeinmodel-concept)

## Open punten

- Theming en bewaartermijn: [T6](../map/T6-theming-multi-school.md), [T7](../map/T7-privacy-toegankelijkheid.md).
