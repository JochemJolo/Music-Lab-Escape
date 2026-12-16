# DEC-007 — Puzzeltype C: 4 fragmenten, 4 instrumenten, alles goed

- **Status:** besloten
- **Datum:** 2026-12-08
- **Besloten door:** eigenaar/opdrachtgever
- **Bron:** gesprek 2026-12-08
- **Gerelateerd:** [T2](../map/T2-puzzeltypen-datamodel.md), FO §5, SPEC-002
- **Vervangen door:** —

## Context

FO §5 beschrijft type C als "meerdere fragmenten aan instrumenten koppelen" zonder aantallen of scoreregel. Zonder die twee gegevens is het datamodel niet te bepalen.

## Besluit

**Decision:**

1. Een C-puzzel bestaat uit **precies 4 fragmenten en 4 instrumenten**.
2. Elk fragment hoort bij **precies één** instrument en elk instrument bij **precies één** fragment (een permutatie).
3. De puzzel is **goed als alle 4 koppelingen goed zijn**. Er is geen deelscore.
4. A en B blijven enkelvoudige keuzes met precies één juist antwoord.

## Model

| Type | Interactie | Opslag |
| --- | --- | --- |
| A | Klik één van 2–4 instrumentafbeeldingen | `PuzzleOption` met `is_correct` |
| B | Sleep het instrument naar het juiste soortvak (tikken kan ook) | `PuzzleOption` = soortvakken, één met `is_correct` |
| C | Sleep 4 fragmenten naar 4 instrumenten | `PuzzleOption` = de 4 instrumenten; `PuzzleFragment` = audio + `correct_option_id` |

- `PuzzleFragment`: `puzzle_id`, `audio_path`, `correct_option_id`, `positie`. Alleen voor type C.
- `Attempt`: één per speler per puzzel. Het antwoord wordt als JSON bewaard: bij A/B de gekozen `option_id`, bij C de vier koppelingen (`fragment_id` → `option_id`).
- De beoordeling gebeurt server-side; `is_correct` is een kolom, geen clientberekening.
- Bij C is `is_correct` pas waar als alle vier de koppelingen overeenkomen.

## Gevolgen

- Er is een extra tabel nodig (`PuzzleFragment`); `PuzzleOption` alleen was niet genoeg.
- De UI voor C heeft vier sleepbare fragmenten en vier zichtbare doelvakken. Elk fragment heeft een eigen afspeelknop.
- Een gedeeltelijk juiste C-puzzel is fout. Dat is bewust: geen deelscore, geen ranglijst.
- De inhoud (welke vier fragmenten en instrumenten) is data, geen schema.

## Bewijs

Acceptatiecriteria in SPEC-002: een C-puzzel met precies 4 paren; alleen 4 van 4 goed is goed; een gedeeltelijk juiste koppeling (de test gebruikt 2 van 4 goed, twee paren verwisseld) is fout; een fragment kan maar op één instrument worden gelegd. Omdat de koppelingen een permutatie vormen, kan een 3-van-4-uitkomst niet voorkomen: wie één paar fout heeft, heeft er automatisch minstens twee fout.
