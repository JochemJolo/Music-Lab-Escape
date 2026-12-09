# Audio bij de puzzels

Deze map bevat de mediabestanden uit de **vaste seed-set** (DEC-011). De client levert nooit een pad of bestand aan; de database bewaart een pad relatief aan deze map (TO §7).

## Placeholder

`placeholder-tone.wav` is een gegenereerde testtoon van 1,5 seconde. Hij hoort bij de tijdelijke type A-puzzel uit `PuzzleSeeder` en is **geen** echte puzzelinhoud. Vervang dit bestand en de seed zodra de echte fragmenten beschikbaar zijn.

## Beveiliging

- Audio van **type A** is alleen via de hostroute `/host/sessions/{session}/audio` bereikbaar en nooit als publiek bestand (DEC-012). Zet dit materiaal dus niet in `public/`.
- Audio van **type C** is bewust wel voor spelers bereikbaar (DEC-012); die route komt met SPEC-002.
