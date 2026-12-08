# Provenance — overgenomen skills

Deze skills zijn overgenomen uit de lokale **agent-skills-warehouse** en aangepast aan dit project.

- **Bron:** `agent-skills-warehouse/repos/gglerum-project-agent-toolkit/`
- **Catalogusreview:** 2026-11-19 (423 entries)
- **Oorspronkelijke paden:**
  - `skills/record-keeping/`
  - `skills/spec-traceability/`
  - `skills/decision-map/`
  - `skills/session-start/`
  - `skills/session-finish/`
  - `skills/evidence-review/`
- **Bestemming:** `.opencode/skills/<id>/`
- **Overgenomen bestanden:** `SKILL.md`, `ORIGIN.md`, `ORIGIN.json` en, waar aanwezig, `LICENSE-Matt-Pocock`.

## Aanpassingen

- Interne verwijzingen naar `../../tools/...` zijn vervangen door projectlokale paden onder `docs/`.
- `record-keeping` gebruikt nu Markdown-records en handmatige indexen; de Python-tools uit de bron zijn bewust nog niet overgenomen.
- `session-start` en `session-finish` verwijzen naar de commando's en docs van dit project in plaats van naar `git-checks`, `service-readers` en `deployment-receipt`.
- `spec-traceability`, `decision-map` en `evidence-review` verwijzen naar `docs/spec/`, `docs/MAP.md` en de autoriteitsorde in `AGENTS.md`.
- Geen absolute paden naar de warehouse opgenomen; de skills blijven bruikbaar als het project verplaatst of gekloond wordt.

## Licenties en attributie

De `ORIGIN.*`-bestanden en de meegekopieerde licentiebestanden blijven leidend. Verwijder of herschrijf ze niet. Bij verdere aanpassing: noteer de wijziging hier en in het betreffende `ORIGIN.md`.
