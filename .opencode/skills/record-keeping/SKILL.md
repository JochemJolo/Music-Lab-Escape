---
name: record-keeping
description: "Leg besluiten, bevindingen, feedback en ontwerpstukken vast als één bestand per item, werk de index bij en zoek eerst voordat je iets als 'nog niet besloten' of 'nog niet ontworpen' bestempelt."
---

# Record keeping

Gebruik deze skill wanneer een sessie een besluit neemt, een probleem vindt, feedback krijgt, een scherm toevoegt of wijzigt, of moet antwoorden op "is dit al besloten of ontworpen?". Lees eerst bestaande records; voeg alleen iets toe als het duurzaam is.

## Principes

- **Eén bron per feit.** De tekst van een besluit staat alleen in het besluitbestand. FO/TO, specs, wireframes, skills en handoffs noemen alleen het ID en kopiëren de tekst niet.
- **Eén bestand per item, index apart.** Records zijn handmatig beheerde bestanden, zodat parallelle branches zelden conflicteren. De index wordt bijgewerkt en nooit als tweede inhoudelijke bron gebruikt.
- **Supersede, niet herschrijven.** Een vervangen besluit verhuist naar `docs/besluiten/archief/`, krijgt status `superseded` en blijft vindbaar. ID's worden nooit hergebruikt.
- **Eerst zoeken, dan beweren.** Voordat je schrijft "hier is nog geen ontwerp/besluit voor", doorzoek je `docs/besluiten/`, `docs/bevindingen/`, `docs/ontwerp/` en `docs/MAP.md`. Alleen een expliciete "niet gevonden"-uitkomst met wat je zocht, onderbouwt die zin.
- **In dezelfde sessie vastleggen.** Een antwoord in de chat dat een besluit verandert, wordt nu een record of een supersession. Laat "hier moet nog een besluit over komen" niet als losse notitie in een handoff staan. Claim geen goedkeuring van een persoon zonder vastgelegde bron.

## Waar staat wat

| Soort | Locatie | Index |
| --- | --- | --- |
| Besluiten (ADR's) | `docs/besluiten/DEC-nnn-*.md` | `docs/besluiten/README.md` |
| Bevindingen en bugs | `docs/bevindingen/F-nnn-*.md` | `docs/bevindingen/README.md` |
| Feedback | `docs/bevindingen/FB-nnn-*.md` | `docs/bevindingen/README.md` |
| Ontwerp en wireframes | `docs/ontwerp/` | `docs/ontwerp/README.md` |
| Specs en acceptatiecriteria | `docs/spec/` | `docs/spec/index.md` |
| Projectkaart en open vragen | `docs/MAP.md` + `docs/map/` | `docs/MAP.md` |

Gebruik de templates in de betreffende map. Verwijder de placeholders niet half: een record met "TBD" is geen besluit.

## Routine

1. **Bij de start:** lees `docs/MAP.md`, de openstaande besluiten en bevindingen, en de spec van de slice. Kijk met `git status` en `git log --oneline -5` wat er al ligt.
2. **Tijdens het werk:** nieuw besluit → kopieer `docs/besluiten/TEMPLATE.md`; nieuw probleem → kopieer `docs/bevindingen/TEMPLATE.md`; nieuw of gewijzigd scherm → werk `docs/ontwerp/README.md` bij; gewijzigde eis → werk het FO of de spec bij.
3. **Voor het stoppen:** loop de checklist in `docs/README.md` na en werk de indexen bij. Verwijder geen mislukte sporen; leg ook de fout en het bewijs vast.
4. **Bij conflict:** stop met bouwen, leg het conflict vast als besluit (status `open`) en vraag de ontbrekende beslissing. Pas daarna de lagere laag aan.

## Later

De bron bevat Python-tools (`decision-records`, `finding-records`, `design-register`) die indexen genereren en op drift controleren. Die zijn nog niet overgenomen: bij deze projectgrootte is Markdown met een handmatige index voldoende. Voeg ze toe zodra het aantal records of wireframes groot genoeg is; de bestandsnamen en de "één bron per feit"-regel blijven dan leidend.
