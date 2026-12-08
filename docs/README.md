# Documentatie — Music Lab Escape Room

Deze map is de onderhoudbare bron van het ontwerp. De applicatie staat in `music-Lab/`; de oorspronkelijke documenten staan in `Before the start/`.

## Autoriteitsorde

Er is niet één document dat alles bepaalt. Per domein geldt een andere bron; bij twijfel wint het besluit dat de verdeling vastlegt.

| Domein | Leidend |
| --- | --- |
| Spelvorm, schermen, flow, rollen | [`projectplan.md`](projectplan.md) |
| Vraagtypen (A/B/C) | [`functioneel-ontwerp.md` §5](functioneel-ontwerp.md#5-de-drie-puzzeltypen) |
| Contentmodel (zonder `Room`) | [`functioneel-ontwerp.md`](functioneel-ontwerp.md) |
| Techniek, architectuur, beveiliging | [`technisch-ontwerp.md`](technisch-ontwerp.md) |
| Keuzes en afwijkingen | [`besluiten/`](besluiten/README.md) — hoogste autoriteit bij conflict |
| Acceptatiecriteria per feature | [`spec/`](spec/index.md) |
| Code en comments | Nooit leidend |

De verdeling zelf staat in [DEC-002](besluiten/DEC-002-hybride-spelvorm.md). Verander die niet stilzwijgend: een andere verdeling is een nieuw besluit.

## Index

| Document | Doel |
| --- | --- |
| [projectplan.md](projectplan.md) | Spelvorm, schermen, flow en rollen (leidend) |
| [functioneel-ontwerp.md](functioneel-ontwerp.md) | Vraagtypen A/B/C en contentmodel (gedeeltelijk leidend) |
| [technisch-ontwerp.md](technisch-ontwerp.md) | Architectuur, domeinmodel, routes, beveiliging, tests |
| [glossary.md](glossary.md) | Eenduidige domeintermen |
| [besluiten/README.md](besluiten/README.md) | Besluitenregister en template |
| [bevindingen/README.md](bevindingen/README.md) | Bugs, risico's en feedback |
| [ontwerp/README.md](ontwerp/README.md) | Schermenregister en wireframes |
| [spec/index.md](spec/index.md) | Overzicht van features en acceptatiecriteria |
| [MAP.md](MAP.md) | Projectkaart met open beslissingen |
| [handoff.md](handoff.md) | Overdracht voor een sessie met verse context |
| [bronnen/README.md](bronnen/README.md) | Oorspronkelijke docx/odt/png-bronnen |

## Werkwijze per slice

1. Lees `MAP.md`, de openstaande besluiten en de spec van de slice.
2. Werk de leidende docs bij (projectplan, FO §5, TO) of voeg een besluit toe **vóór** je bouwt.
3. Bouw de slice met tests.
4. Werk de docs bij in dezelfde commit of PR.
5. Loop de checklist hieronder na.

## Checklist voor opleveren

- [ ] De wijziging verwijst naar een eis in het projectplan, het FO of een spec-ID.
- [ ] De leidende docs zijn bijgewerkt als het gedrag of ontwerp verandert.
- [ ] Nieuwe besluiten staan in `docs/besluiten/` met status en datum.
- [ ] Nieuwe bugs/feedback staan in `docs/bevindingen/`.
- [ ] `docs/ontwerp/README.md` is bijgewerkt bij een schermwijziging.
- [ ] De spec heeft acceptatiecriteria en de tests verwijzen ernaar.
- [ ] `docs/handoff.md` is bijgewerkt met de nieuwe stand en de volgende frontier.
- [ ] Geen besluittekst is gedupliceerd; er staat alleen een ID.
- [ ] Relatieve links werken.
- [ ] `cd music-Lab && composer test` is gedraaid (of de relevante subset is benoemd).

## Status

| Document | Status | Versie |
| --- | --- | --- |
| Projectplan | Leidend (spelvorm, schermen) | 1.4 |
| Functioneel ontwerp | Gedeeltelijk leidend (§5, contentmodel) | 1.5 |
| Technisch ontwerp | In opbouw | 0.5 |
| Specs | 5 vastgesteld (001–005), 1 in review (006), 1 vervallen (007), 1 uitgesteld (010) | 0.6 |
| Besluiten | 12 besloten (DEC-002 t/m 013), 1 afgewezen (DEC-001) | 0.8 |
