# Glossary — Music Lab Escape Room

Eén term per begrip. Gebruik deze woorden in het FO, het TO, de specs, de code en de UI. Voeg een term pas toe als hij echt gebruikt wordt.

| Term | Betekenis | Niet gebruiken voor |
| --- | --- | --- |
| **Sessie** | Eén spelronde van één leerkracht met meerdere spelers, met één sessiecode. | Een login-sessie van Laravel |
| **Sessiecode** | Korte code waarmee een speler bij een sessie komt. | Wachtwoord, token |
| **Speler** | Eén kind achter één scherm met alleen een gebruikersnaam; de speler-eenheid. | Leerlingaccount, user, team-lid |
| **Gebruikersnaam** | De naam die een speler bij het joinen kiest; uniek binnen de sessie. | Account, login, e-mailadres |
| **Groepje** | Vervallen (DEC-005): spelers spelen individueel. | Speler |
| **Team** | Vervallen (DEC-005); heet nu `Player`. | Speler |
| **Leerkracht** | De host die de sessie start en volgt; **geen account nodig** (DEC-013). | Beheerder van de hele installatie |
| **Host** | Rol van de leerkracht binnen een sessie; bestuurt de sessie met de hostsleutel. | Server |
| **Hostsleutel** | Onraadbare sleutel waarmee de host zijn sessie bestuurt; zit in een `HttpOnly`-cookie, nooit bij spelers (DEC-013). | Sessiecode, wachtwoord |
| **Ruimte** | Vervallen (DEC-002/004): geen databegrip en geen verhaal meer. | Level, scherm, `Room` |
| **Puzzel** | Eén opdracht binnen een puzzelset. | Vraag (dat is de tekst op het scherm) |
| **Puzzeltype** | A (instrument horen), B (soort kiezen), C (fragmenten koppelen). | Moeilijkheidsgraad |
| **Fragment** | Eén audiofragment binnen een type C-puzzel dat aan een instrument wordt gekoppeld. | Puzzel, antwoordoptie |
| **Poging** | Eén ingestuurd antwoord van een speler op een puzzel. | Antwoordoptie |
| **Antwoordoptie** | Een keuze die een speler kan insturen. | Het juiste antwoord |
| **Puzzelset** | Een verzameling puzzels die de leerkracht kiest bij het starten. | Sessie |
| **Sessiepositie** | Welke puzzel nu aan de beurt is; gedeeld door alle spelers. | Voortgang per speler |
| **Onthulling** | Het moment waarop het goede antwoord aan de klas wordt getoond, direct nadat alle spelers hebben geantwoord of de leerkracht heeft geforceerd (DEC-003/006). | Antwoord |
| **Sleutel** | Vervallen (DEC-002); hoorde bij ruimtevoortgang. | Letterlijke sleutel in de database |
| **Wireframe** | Schermschets in `docs/ontwerp/`. | Werkende UI |
| **FO** | Functioneel ontwerp: wat en waarom. | Technische keuzes |
| **TO** | Technisch ontwerp: hoe. | Spelregels |
| **Spec** | Acceptatiecriteria per feature in `docs/spec/`. | Het hele FO |
| **Besluit (DEC)** | Vastgelegde keuze of afwijking in `docs/besluiten/`. | Een open vraag |
| **Bevinding (F/FB)** | Bug, risico of feedback in `docs/bevindingen/`. | Een besluit |
