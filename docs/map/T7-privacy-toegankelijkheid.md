# T7 — Privacy, bewaartermijn, toegankelijkheid

- **Type:** menselijk gesprek
- **Status:** geblokkeerd
- **Eigenaar:** nog niet geclaimd
- **Prerequisites:** T5, T8
- **Gerelateerd:** FO §3, TO §8

## Vraag

- Hoe lang blijven sessies, spelers en pogingen bewaard?
- Mag een leerkracht resultaten verwijderen?
- Wordt er iets gelogd dat herleidbaar is tot een kind? (IP, browsernaam, tijdstip)
- Welke toegankelijkheidseisen gelden: contrast, toetsenbord, schermlezer, kleurenblindheid?
- Is er een privacyverklaring nodig voor de school?

## Waarom dit blokkeert

Bewaartermijn bepaalt of er een opruimtaak en een `deleted_at` nodig zijn. Toegankelijkheid bepaalt de UI-componenten (focus, labels, contrast) en kan achteraf veel herwerk kosten.

## Minimale lat

- Geen persoonsgegevens van leerlingen; alleen een gebruikersnaam (voornaam of nicknaam, geen achternaam).
- Elke knop en elk veld heeft een label en is met het toetsenbord bereikbaar.
- Contrast voldoet aan WCAG AA voor tekst.
- Grote letters: minimaal 18 px tekst, 24 px of groter voor antwoorden en knoppen.
- Een kind uit de bovenbouw snapt elk scherm zonder uitleg; toets dit met een kind of een volwassene die het spel niet kent.
- Feedback wordt niet alleen met kleur gegeven (vinkje/kruis + tekst).
- Resultaten zijn alleen voor de host zichtbaar.

## Antwoord

<nog niet beantwoord>

## Bewijs

Besluit + een controle met toetsenbord en een contrastcheck.
