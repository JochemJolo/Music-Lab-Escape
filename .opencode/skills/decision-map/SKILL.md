---
name: decision-map
description: "Breng een meer-sessie-traject in kaart als beslissingstickets, bepaal de huidige frontier en bewaar onzekerheid zonder ongeautoriseerd te gaan bouwen."
---

# Decision map

Spreek eerst af wat "klaar" betekent. Lees bestaande besluiten en specs. Gebruik een kaart alleen als er echte onzekerheid over meerdere sessies bestaat; een duidelijke losse taak heeft geen extra structuur nodig.

Gebruik `docs/MAP.md` als index en `docs/map/` voor de tickets. Elk ticket bevat:

- de vraag;
- het type: onderzoek, prototype, menselijk gesprek of taak;
- prerequisites;
- eigenaar/claim;
- status: `open`, `bezig`, `beantwoord`, `geblokkeerd`, `vervallen`.

Maak eerst een echt ticketbestand voordat je afhankelijkheden koppelt. De **frontier** bestaat uit open, niet-geclaimde tickets waarvan alle prerequisites zijn opgelost. Houd onbekend terrein apart van afgewezen scope.

Los één geautoriseerd frontier-ticket per keer op. Leg het antwoord en het bewijs vast in het ticket, werk `docs/MAP.md` bij met een korte link, en verplaats alleen besluiten die daadwerkelijk ergens horen naar `docs/besluiten/`. Maak onderscheid tussen plannen en het uitvoeren van het resulterende ontwerp. Gebruik een handoff om de volgende frontier aan te wijzen; beantwoord nooit een vraag namens een menselijke deelnemer.
