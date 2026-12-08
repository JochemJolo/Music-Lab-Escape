---
name: session-start
description: "Verzamel compacte repository- en backlog-evidence, prioriteer onaf werk en start een geautoriseerde codingsessie."
---

# Session start

Verzamel branch/HEAD, dirty state, niet-gepusht werk, open PR-state en de relevante backlog met compacte commando's. Houd "niet beschikbaar" en "leeg" uit elkaar. Hergebruik een bestaande handoff als de taak daarin al is geautoriseerd.

Lees daarna `docs/MAP.md`, `docs/besluiten/README.md`, `docs/bevindingen/README.md` en de spec van de slice. Rangschik onaf werk en bevestigde defecten vóór nieuw werk, tenzij de eigenaar een andere prioriteit vraagt. Controleer of een gemeld defect nog bestaat voordat je het presenteert. Presenteer kort de voorgestelde scope en verificatie. Vraag alleen om een beslissing die echt ontbreekt; bestaande autorisatie blijft geldig.

## Commando's voor dit project

```powershell
git status --short
git log --oneline -5
git branch --show-current
```

Gebruik de branch- en commitconventies uit `AGENTS.md`. Claim tracker-items of maak branches alleen binnen de afgesproken permissions. Voer nog geen volledige testsuite uit bij de start; dat hoort bij `session-finish`.
