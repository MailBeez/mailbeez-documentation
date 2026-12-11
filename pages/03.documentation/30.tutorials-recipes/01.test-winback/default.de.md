---
title: "Kundenrückgewinnung vor dem Versand testen"
slug: rueckgewinnung-testen
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
    tag:
        - "Winback Testkunde"
        - "Rückgewinnung testen"
        - "Kundenrückgewinnung testen"
        - "Winback testen"
---

Teste, welche Käufer **Inaktive Kunden zurückgewinnen** auswählt. Du verwendest dafür zwei Testbestellungen, die sich nur im Versanddatum unterscheiden.

[doc-example]
Du wählst 90 Tage Wartezeit. Eine Bestellung wurde vor 95 Tagen verschickt, die andere vor 80. Welchen Käufer erwartest du heute im Simulationsergebnis?
[/doc-example]

[doc-steps]
[doc-step]
**Zwei Testbestellungen aussuchen**

Suche zwei Kunden, deren letzte Bestellung den Versandstatus hat. Bei der einen liegt der Statuswechsel 95 Tage zurück, bei der anderen 80. Keiner von beiden sollte die erste Erinnerung schon erhalten haben. Notiere, welche Adresse zu welcher Bestellung gehört.
[/doc-step]
[doc-step]
**Den Flow einrichten**

Öffne unter **Kampagnen → Automatisierung → MailBeez Flows** den Flow [Inaktive Kunden zurückgewinnen](/mailbeez/winback_advanced).

- **Bestell-Status**<br>
  Dein Versandstatus
- **Alter der letzten Bestellung (Status)**<br>
  90
- **Höchst-Alter der Bestellung**<br>
  120

Verwende eine einzelne E-Mail ohne Gutschein. Wähle oben rechts **Simulation**. Für eine Kopie richte die [Simulationsadresse](/configbeez/config_simulation) ein.
[/doc-step]
[doc-step]
**Simulation starten und vergleichen**

| Bestellung verschickt | Erwartetes Ergebnis |
| --- | --- |
| vor 80 Tagen | Nicht ausgewählt. Die Erinnerung ist erst nach 90 Tagen fällig. |
| vor 95 Tagen | Ausgewählt. Das ist dein Testkunde. |
| vor 125 Tagen | Nicht ausgewählt. Die Bestellung liegt außerhalb des Rückblicks von 120 Tagen. |
[/doc-step]
[doc-step]
**Den geplanten Lauf prüfen**

Die manuelle Simulation testet die Auswahl. Den automatischen Lauf prüfst du unter [Den ersten Lauf prüfen](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen).
[/doc-step]
[/doc-steps]

## Wenn der Käufer mit 95 Tagen fehlt

Prüfe das Datum des Statuswechsels, ob es wirklich seine letzte Bestellung ist und ob er diese E-Mail schon erhalten hat.
