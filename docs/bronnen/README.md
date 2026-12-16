# Bronnen

De oorspronkelijke documenten staan in `Before the start/`. Ze zijn **invoer**, geen onderhoudbare bron. De Markdown-versies in `docs/` zijn leidend.

| Bestand | Type | Inhoud | Markdown-bestemming |
| --- | --- | --- | --- |
| `Functioneel ontwerp Music Lab Escape Room.docx` | Word | Verhaal, doelgroep, puzzeltypen, rollen, schermen, use cases | [functioneel-ontwerp.md](../functioneel-ontwerp.md) |
| `Projectplan Music Lab Escape Room.docx` | Word | Projectplan (01-12-2026): aanleiding, eisen, planning, risico's; deels achterhaald door latere besluiten | Achtergrond bij [projectplan.md](../projectplan.md) |
| `projectplan Music escape room.yaml` | YAML | MoSCoW-plan; leidend voor spelvorm en schermen | [projectplan.md](../projectplan.md) |
| `Intake Gesprek.odt` | ODT | Intake, Kahoot-inspiratie, stack, schermconcept | Verwerkt in FO en TO |
| `Music Lab escape Room.odt` | ODT | Doelen, 6-wekenplan, ureninschatting | Verwerkt in FO en TO |
| `Mijn Technisch ontwerp.png` | PNG | Schermflow v1 | [ontwerp/schermen-v1.png](../ontwerp/schermen-v1.png) |
| `Technisch ontwerp van AI.png` | PNG | Schermflow v2 | [ontwerp/schermen-v2.png](../ontwerp/schermen-v2.png) |
| `Technische Ontwerp.paint` | Paint.NET | Technische ontwerpschets; nog niet uitgelezen | Historische bron |
| `Puzzel B+C.png` | PNG | Ruwe schets van de puzzelschermen B en C | Nog geen Markdown-versie; genoemd in [ontwerp/README.md](../ontwerp/README.md) |

## Regels

- Bewerk de originelen niet; ze zijn het historische bewijs van wat er is afgesproken.
- Verandert het ontwerp, wijzig dan de Markdown-versie en laat de export staan.
- Voeg een nieuwe bron toe aan deze tabel voordat je hem gebruikt.

## .docx uitlezen

Zonder Word, met PowerShell:

```powershell
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [System.IO.Compression.ZipFile]::OpenRead('pad\naar\document.docx')
$entry = $zip.Entries | Where-Object { $_.FullName -eq 'word/document.xml' }
$reader = New-Object System.IO.StreamReader($entry.Open(), [Text.Encoding]::UTF8)
$xml = $reader.ReadToEnd(); $reader.Close(); $zip.Dispose()
$text = ($xml -replace '</w:p>', "`n" -replace '<w:tab[^>]*/>', "`t" -replace '<[^>]+>', '')
[Net.WebUtility]::HtmlDecode($text)
```

Dit levert platte tekst op zonder opmaak. Tabellen komen als losse regels terug; controleer die met de hand.
