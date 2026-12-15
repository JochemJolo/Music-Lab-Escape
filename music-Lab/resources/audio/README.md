# Audio bij de puzzels

Deze map bevat de mediabestanden uit de **vaste seed-set** (DEC-011). De client levert nooit een pad of bestand aan; de database bewaart een pad relatief aan deze map (TO §7).

## Seed

De tijdelijke testset gebruikt vier instrumentfragmenten:

| Bestand          | Puzzel                                                   |
| ---------------- | -------------------------------------------------------- |
| `trompet.mp3`    | Type A (juiste antwoord: Trompet) en fragment van type C |
| `viool.mp3`      | Fragment van type C                                      |
| `dwarsfluit.mp3` | Fragment van type C                                      |
| `drum.mp3`       | Fragment van type C                                      |

De fragmentvolgorde van type C wijkt bewust af van de instrumentvolgorde, zodat de volgorde het antwoord niet verraadt (SPEC-002 AC-17).

`placeholder-tone.wav` is een gegenereerde testtoon en wordt alleen nog door de factories en tests gebruikt. Het is **geen** puzzelinhoud.

## Beveiliging

- Audio van **type A** is alleen via de hostroute `/host/sessions/{session}/audio` bereikbaar en nooit als publiek bestand (DEC-012). Zet dit materiaal dus niet in `public/`.
- Audio van **type C** is bewust wel voor spelers bereikbaar; dat loopt via `/play/fragments/{fragment}/audio` en alleen tijdens de vraagfase van de huidige C-puzzel.
