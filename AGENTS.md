# AGENTS.md — Music Lab Escape Room

Instructies voor coding agents in deze repository. Lees dit bestand voordat je iets wijzigt.

## 1. Wat dit project is

Een educatieve muziekquiz over muziekinstrumenten voor groep 6–8 van de basisschool. Een leerkracht start een sessie, spelers joinen met een code en een gebruikersnaam (geen account), en alle spelers krijgen tegelijk dezelfde puzzel (type A, B of C). Zodra iedereen heeft geantwoord of de leerkracht forceert, volgt de onthulling. Er worden geen persoonsgegevens van leerlingen opgeslagen.

De applicatie is een Laravel 13 + Inertia 3 + React 19 + TypeScript-starter kit met Fortify. Het speldomein is gebouwd volgens de specs: sessies zonder account, spelers met alleen een gebruikersnaam, puzzels van type A, B en C, onthulling, klassestatistiek en het eindscherm. De standaardpagina's, auth en de users/cache/jobs-migraties van de starter kit bestaan daarnaast.

## 2. Mapstructuur

```text
Music Lab Escape/
  AGENTS.md              ← dit bestand
  docs/                  ← onderhoudbare documentatie (leidend)
  Before the start/      ← oorspronkelijke docx/odt/png (alleen lezen)
  music-Lab/             ← de Laravel-applicatie
  .opencode/skills/      ← projectlokale agent-skills
```

- Werk in `music-Lab/` voor code; `docs/` voor ontwerp en besluiten.
- Wijzig niets in `Before the start/`; dat is historisch bewijs.
- `docs/projectplan.md` is leidend voor spelvorm en schermen; het [FO](docs/functioneel-ontwerp.md) alleen voor de vraagtypen en het contentmodel (DEC-002).

## 3. Autoriteitsorde

Er is niet één leidend document. Per domein geldt een andere bron; een besluit in `docs/besluiten/` wint bij conflict.

| Domein | Leidend |
| --- | --- |
| Spelvorm, schermen, flow, rollen | `docs/projectplan.md` |
| Vraagtypen (A/B/C) | `docs/functioneel-ontwerp.md` §5 |
| Contentmodel (zonder `Room`) | `docs/functioneel-ontwerp.md` |
| Techniek, architectuur, beveiliging | `docs/technisch-ontwerp.md` |
| Keuzes en afwijkingen | `docs/besluiten/` |
| Acceptatiecriteria per feature | `docs/spec/` |
| Code en comments | Nooit leidend |

De verdeling staat in [DEC-002](docs/besluiten/DEC-002-hybride-spelvorm.md). Verander die niet stilzwijgend.

Een besluit met status `open` of `voorgesteld` is **geen** eis. Bouw er niet op.

## 4. Verplichte routine per wijziging

1. **Start:** lees `docs/handoff.md` (overdracht), `docs/MAP.md`, `docs/besluiten/README.md`, `docs/bevindingen/README.md` en de spec van de slice. Draai `git status --short` en `git log --oneline -5`.
2. **Voor het bouwen:** hoort deze wijziging bij een eis in het projectplan, het FO of een spec-ID? Zo nee, stop en vraag. Verandert het gedrag of ontwerp? Werk eerst de leidende docs bij of voeg een besluit toe.
3. **Bouwen:** dunne verticale slice, met tests voor de spelregels.
4. **Afronden:** docs bijwerken, checks draaien, handoff schrijven.

Een antwoord in de chat dat een besluit verandert, is pas geldig als het in `docs/besluiten/` staat.

## 5. Checks

Vanuit `music-Lab/`:

```powershell
composer test        # config:clear + Pint check + PHPStan + PHPUnit
composer ci:check    # npm run check + npm run types:check + composer test
npm run check        # frontend lint/format
npm run types:check  # tsc --noEmit
npm run build        # productiebuild
```

- Draai bij een kleine wijziging de gerichte subset en zeg precies wat je wel en niet hebt gedraaid.
- Verlaag een kwaliteitspoort niet stilzwijgend: geen overgeslagen tests, geen `@ts-ignore`, geen verlaagde PHPStan-level, geen uitgezette Pint-regel. Dat vereist een besluit.
- Een groene build bewijst geen deployment of merge-permissie.

## 6. Codeconventies

- **Controllers** zijn dun: valideren, autoriseren, één domeinservice aanroepen, Inertia-props teruggeven.
- **Spelregels** staan in PHP (domeinlaag), nooit in React. De client berekent geen score en kent het juiste antwoord niet vóór de response.
- **Autorisatie** via policies; nooit alleen door een knop te verbergen.
- **Validatie** met Form Requests aan de rand; geen gevalideerde data doorgeven aan de client die de client niet nodig heeft.
- **Types:** TypeScript strict; Props expliciet benoemen; geen `any` zonder reden.
- **UI:** Tailwind 4 + bestaande Radix-componenten in `resources/js/components/ui`. Hergebruik wat er is voordat je iets nieuws toevoegt.
- **Toegankelijkheid:** elk veld en elke knop heeft een label, is met het toetsenbord bereikbaar en feedback is niet alleen kleur.
- **Kinderrichtlijn:** een kind uit de bovenbouw moet het zonder uitleg snappen. Grote letters (≥18 px, antwoorden ≥24 px), heldere kleuren, één taak per scherm, korte instructie. Zie `docs/ontwerp/README.md`. Kleur is nooit het enige signaal.
- **Taal:** UI-teksten in het Nederlands, kort en zonder moeilijke woorden. Code, commits en docs in het Nederlands waar het om uitleg gaat; identifiers in het Engels.

## 7. Git

- Branch vanaf `main`; gebruik een beschrijvende naam, bijvoorbeeld `feat/sessie-join`.
- Commit in kleine stappen met een werkende check.
- Verwijs in de commit naar het spec- of scherm-ID als dat bestaat.
- Push, PR en merge alleen als de eigenaar dat vraagt.

## 8. Skills

Deze skills staan in `.opencode/skills/` en worden automatisch aangeboden:

| Skill | Wanneer |
| --- | --- |
| `session-start` | Bij het begin van een werksessie |
| `session-finish` | Bij het afronden van een wijziging |
| `record-keeping` | Bij een besluit, bug, feedback of schermwijziging |
| `spec-traceability` | Om een wijziging aan een eis te koppelen |
| `decision-map` | Bij onzekerheid over meerdere sessies |
| `evidence-review` | Bij het reviewen van een wijziging |

Herkomst en aanpassingen staan in `.opencode/skills/PROVENANCE.md`. Wijzig `ORIGIN.*` en licentiebestanden niet.

## 9. Wat je niet doet zonder expliciete opdracht

- Geen spelcode bouwen op een open besluit (zie `docs/MAP.md`).
- Geen nieuwe dependency toevoegen als de standaardstack het kan.
- Geen `.env`, secrets of databasebestanden committen.
- Geen leerlinggegevens, accounts of tracking toevoegen.
- Geen bestaande tests verwijderen of verzwakken om een build groen te krijgen.
- Geen bestanden in `Before the start/` wijzigen of verwijderen.
- Geen `git push`, PR of merge zonder opdracht.

## 10. Omgeving

- PHP 8.4, Node 24 en Python 3.13 zijn beschikbaar.
- Git staat op `C:\Program Files\Git\cmd\git.exe`. Staat `git` niet op PATH in de huidige shell, gebruik dan dat volledige pad of `C:\Program Files\Git\bin\bash.exe`.
- `.docx`- en `.odt`-bronnen zijn geen onderhoudbare documenten; zie `docs/bronnen/README.md` voor uitlezen.
