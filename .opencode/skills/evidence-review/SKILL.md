---
name: evidence-review
description: "Review een wijziging tegen codegedrag, leidende eisen en betekenisvol faalbewijs."
---

# Evidence review

Leg het vergelijkingspunt vast (commit, branch of merge-base) en bekijk de volledige relevante diff plus aanroepers en tests. Scheid correctheid, eisconformiteit, beveiligingsgrenzen, testwaarde en onnodige complexiteit.

Benoem bij elke bevinding een concreet trigger-scenario, het geraakte pad en het gevolg. Verifieer een vermoeden in plaats van het als stijlvoorkeur te beweren. Houd ongeverifieerd risico apart van een gereproduceerde fout en houd losse follow-ups gescheiden. Toets wijzigingen aan tests of verwachtingen tegen een onafhankelijk orakel: een aangepaste test die de nieuwe code goedkeurt, is geen bewijs.

Gebruik de autoriteitsorde uit `AGENTS.md` en de spec uit `docs/spec/`. Doe alleen een tweede focuspass als betekenisvolle fixes dat vereisen.
