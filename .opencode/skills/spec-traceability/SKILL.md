---
name: spec-traceability
description: "Traceer een wijziging of reviewbevinding naar de eigenaar-eis in het FO, TO of de spec, en bewaak de autoriteitsorde."
---

# Spec traceability

Start bij `docs/spec/index.md` en de autoriteitsorde in `AGENTS.md`: **functioneel ontwerp → technisch ontwerp → besluiten → specs → code**. Lees alleen de relevante secties.

Benoem bij elke wijziging of review de exacte invariant of acceptatievoorwaarde die je implementeert of toetst, plus de test of het bewijs dat aantoont dat eraan is voldaan. Verwijs naar de sectie (bijvoorbeeld `FO §5 Puzzel A` of `SPEC-003 AC-2`).

Volg kruisverwijzingen alleen wanneer de wijziging die grens overschrijdt. Als de implementatie een leidende eis zou moeten veranderen, stop en leg het conflict vast als besluit in `docs/besluiten/`; pas daarna de eis aan. Pas verwachtingen of specs nooit aan om bestaande code te laten kloppen. Afgeleide documenten, exports en agentinstructies overschrijven de autoriteitsorde niet.

Als er nog geen spec voor de slice bestaat, maak die eerst met `docs/spec/TEMPLATE.md` en voeg hem toe aan `docs/spec/index.md`.
