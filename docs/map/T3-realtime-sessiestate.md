# T3 — Polling of broadcasting voor sessiestate?

- **Type:** onderzoek
- **Status:** open
- **Eigenaar:** nog niet geclaimd
- **Prerequisites:** T2 (beantwoord)
- **Gerelateerd:** TO §6, SPEC-004, SPEC-006, DEC-005

## Vraag

Moet het spelersscherm de staat pollen, of duwt de server updates via WebSockets? En hoe weet de leerkracht dat een speler een puzzel heeft opgelost?

## Afweging

| | Polling | Broadcasting |
| --- | --- | --- |
| Infrastructuur | Geen extra | Websocket-server of hosted dienst |
| Latency | Seconden | Direct |
| Complexiteit | Laag | Configuratie, verbindingen, herverbinden |
| Past bij | Enkele spelers in één klaslokaal | Grotere belasting of strikte realtime-eis |

## Scope na DEC-002 en DEC-005

Het spel is klassikaal en docentgestuurd. De gedeelde staat is daardoor klein: de sessiestatus (`waiting`, `playing`, `finished`) en, tijdens `playing`, de fase `question` of `revealed` (in de UI: wachtend, vraag, onthulling, klaar). Alle spelers zien hetzelfde. Maar sinds DEC-005 speelt elk kind op een eigen scherm en eist DEC-011 **minstens 30 spelers** per sessie, met ruimte voor meer. Dat is de belasting die je moet meten: 30+ pollers op één sessie, plus de leerkracht. Polling blijft waarschijnlijk genoeg; broadcasting is alleen nodig als de vertraging bij de onthulling storend blijkt.

## Aanpak

Meet met een prototype: hoeveel spelers, welke interval, wat is de waarneembare vertraging? Kies op basis van de meting, niet op gevoel. Leg de keuze vast als besluit.

## Antwoord

<nog niet beantwoord>

## Bewijs

Meting of prototype met waargenomen vertraging en belasting.
