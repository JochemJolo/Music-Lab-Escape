---
name: session-finish
description: "Sluit een codewijziging af met de relevante checks, review, documentatie-update en een expliciete handoff."
---

# Session finish

Verzamel de volledige gewijzigde scope, inclusief staged/unstaged bestanden en branchcommits. Respecteer de eigenaar van vendored bestanden. Draai de relevante checks en tests uit `AGENTS.md`; bekijk de eindinhoud nadat fixers hebben gedraaid. Gebruik het coveragebeleid van dit project, geen universele drempel uit een andere repo.

## Checks voor dit project

```powershell
cd music-Lab
composer test          # config:clear + Pint check + PHPStan + PHPUnit
npm run check          # frontend checks
npm run types:check    # TypeScript
```

Draai bij een kleine wijziging de gerichte subset en zeg precies wat je wel en niet hebt gedraaid.

## Afronden

- Review bevestigde defecten en hun faalscenario. Leg afgewezen bevindingen met reden en open follow-ups apart vast.
- Werk de relevante docs bij: FO/TO, de spec, `docs/besluiten/`, `docs/bevindingen/` en `docs/ontwerp/README.md`.
- Werk de handoff bij en noem de volgende frontier uit `docs/MAP.md`.
- Commit, push, open een PR, reageer extern of merge alleen binnen de autorisatie van dit project. Lees de branch/PR-state opnieuw vlak voor een geautoriseerde publicatie.
- Een groene build bewijst geen deployment of merge-permissie. Stop bij aanhoudende auth/config-fouten in plaats van retries te verzinnen.
