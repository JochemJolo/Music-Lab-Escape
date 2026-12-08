# DEC-001 — Documentautoriteit: FO leidend, projectplan historisch

- **Status:** afgewezen
- **Datum:** 2026-12-02 (voorstel), 2026-12-08 (afgewezen)
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** `Before the start/Functioneel ontwerp Music Lab Escape Room.docx`, `Before the start/projectplan Music escape room.yaml`
- **Gerelateerd:** FO §11, [MAP T1](../map/T1-documentautoriteit.md), [MAP T2](../map/T2-puzzeltypen-datamodel.md)
- **Vervangen door:** [DEC-002](DEC-002-hybride-spelvorm.md)

## Context

Er zijn twee documenten die het spel beschrijven en ze spreken elkaar tegen:

- Het **functioneel ontwerp** beschrijft een escape room met drie ruimtes en drie muziekpuzzeltypen (instrument horen, soort kiezen, fragmenten koppelen). Het is het meest uitgewerkte document en bevat verhaal, doelgroep, schermen en use cases.
- Het **projectplan** beschrijft een Kahoot-achtige quiz met meerkeuze- en open vragen, een vragenlijstkeuzescherm en een "goedeantwoordscherm" met het aantal groepjes dat het goed had.

Beide kunnen niet leidend zijn. Zonder keuze bouwt de code twee kanten op en wordt elke spec ambigu.

## Opties

| Optie | Voordeel | Nadeel |
| --- | --- | --- |
| A. FO leidend, projectplan historisch | Meest uitgewerkt, sluit aan op de wireframes en de escape-roomgedachte | Het projectplan moet worden geherformuleerd |
| B. Projectplan leidend | Sluit aan op de eerste MoSCoW-lijst | Minder uitgewerkt, wijkt af van de wireframes en het verhaal |
| C. Mengen | — | Levert precies de ambiguïteit die dit besluit moet wegnemen |

## Besluit

**Decision:** Het functioneel ontwerp is leidend voor wat het spel doet. Het oude projectplan wordt verplaatst naar `docs/archief/projectplan.md` en geldt als historische context, niet als eis. Waar het projectplan een scherm of regel noemt die het FO niet kent, wordt die regel niet gebouwd zonder een nieuw besluit.

## Gevolgen

- Het FO is de hoogste autoriteit; het TO beschrijft de implementatie daarvan.
- Het projectplan wordt niet verwijderd, maar gearchiveerd met een expliciete status.
- De MoSCoW-prioriteiten uit het projectplan gelden alleen voor zover ze in het FO terugkomen.
- Dit besluit is pas geldig als de eigenaar het bevestigt; tot die tijd blijft de status `voorgesteld` en mag er geen spelcode op dit punt worden gebouwd.

## Bewijs

Niet van toepassing: dit voorstel is niet aangenomen.

## Afwijzing

Op 2026-12-08 koos de eigenaar een andere verdeling: de spelvorm blijft die van het projectplan, terwijl de vraagtypen en het contentmodel (zonder ruimtes) uit het FO komen. Zie [DEC-002](DEC-002-hybride-spelvorm.md). Dit bestand blijft staan als historie van het voorstel; het is geen geldende regel.
