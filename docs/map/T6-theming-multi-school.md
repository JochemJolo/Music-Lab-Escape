# T6 — Theming en meerdere scholen

- **Type:** menselijk gesprek
- **Status:** open
- **Eigenaar:** nog niet geclaimd
- **Prerequisites:** —
- **Gerelateerd:** `Documentation/Vragen.md`, TO §1, FO §3

## Vraag

`Documentation/Vragen.md` zegt: maak het zo flexibel mogelijk, zodat scholen het logo en de algemene kleuren kunnen veranderen. Betekent dat:

- één installatie per school, met een eigen configbestand?
- één installatie voor meerdere scholen, met een schoolkeuze en eigen thema per school?
- alleen een logo en twee kleuren, of ook teksten, achtergronden en muziek?

## Waarom dit vroeg moet

Multi-tenancy raakt het datamodel (een `School`-entiteit), de routes (subdomein of pad), de opslag van media en de autorisatie. Achteraf inbouwen is duur. Maar meteen multi-tenant bouwen is overkill als elke school een eigen installatie krijgt.

## Opties

| Optie | Werk | Past bij |
| --- | --- | --- |
| A. Config per installatie | Minimaal: logo + kleuren in config | Elke school eigen deployment |
| B. School-entiteit, één installatie | Migraties, scoping, admin | Meerdere scholen, één beheerder |
| C. Volledig multi-tenant | Subdomeinen, scheiding van data | Aanbieder met veel scholen |

## Advies

Begin met A als de opdrachtgever één school is, maar ontwerp de themawaarden nu al als data (logo-URL, primaire kleur, secundaire kleur) in plaats van hardcoded in Tailwind. Dat houdt B open zonder het nu te bouwen.

## Antwoord

<nog niet beantwoord>

## Bewijs

Besluit + bijgewerkte TO-sectie + een scherm dat met twee thema's correct rendert.
