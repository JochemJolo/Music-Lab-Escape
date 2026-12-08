# T8 — Deployment en database

- **Type:** onderzoek
- **Status:** open
- **Eigenaar:** nog niet geclaimd
- **Prerequisites:** —
- **Gerelateerd:** TO §1, §11

## Vraag

Waar komt de app te draaien en met welke database?

- Lokaal op een schoolcomputer, een schoolserver of hosting?
- SQLite (nu de standaard) of MySQL/PostgreSQL?
- Blijven audio en afbeeldingen op dezelfde server of gaan ze naar objectopslag?
- Hoe wordt de app geüpdatet en geback-upt?
- Moet het werken zonder internet?

## Waarom dit vroeg moet

SQLite en lokale opslag zijn prima voor een demo maar niet voor meerdere gelijktijdige gebruikers op afstand. De keuze beïnvloedt migraties, queued jobs en de media-URL's. [DEC-011](../besluiten/DEC-011-seed-set-en-schaal.md) eist **minstens 30 gelijktijdige spelers per sessie**; de gekozen database en hosting moeten dat aantoonbaar aankunnen.

## Aanpak

Vraag de eigenaar naar de doelomgeving. Kies daarna de eenvoudigste optie die de verwachte belasting aankan. Leg het vast als besluit en werk TO §11 bij.

## Antwoord

<nog niet beantwoord>

## Bewijs

Besluit + een werkende deploy of een expliciet uitgestelde deploy met reden.
