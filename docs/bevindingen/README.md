# Bevindingen

Eén bestand per bug, risico of stuk feedback. De tekst staat alleen in dat bestand.

## Soorten

| Prefix | Soort | Voorbeeld |
| --- | --- | --- |
| `F-nnn` | Technische bevinding of bug | "Sessiecode wordt geaccepteerd na afloop van het spel" |
| `FB-nnn` | Feedback van gebruiker/opdrachtgever | "Knoppen zijn te klein voor groep 6" |

## Statuswaarden

`open` · `in behandeling` · `opgelost` · `afgewezen` · `dubbel`

Een afgewezen bevinding blijft staan met de reden. Verwijder nooit een spoor.

## Werkwijze

1. Zoek eerst of de bevinding al bestaat.
2. Kopieer `TEMPLATE.md` naar `F-nnn-<korte-titel>.md` of `FB-nnn-<korte-titel>.md`.
3. Beschrijf het concrete triggerscenario, het geraakte pad en het gevolg.
4. Reproduceer voordat je een bug als bevestigd presenteert; noteer "niet gereproduceerd" als dat zo is.
5. Werk de tabel bij en sluit af met bewijs (test, screenshot, commit).

## Register

| ID | Titel | Ernst | Status |
| --- | --- | --- | --- |
| [F-001](F-001-html-lang-engels.md) | De pagina zegt dat hij Engels is, terwijl de spelteksten Nederlands zijn | Laag | open |
