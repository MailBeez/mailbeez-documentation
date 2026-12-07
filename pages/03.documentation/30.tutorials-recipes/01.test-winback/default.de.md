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

Prüfe in einem Testshop mit **Inaktive Kunden zurückgewinnen**, welche früheren Käufer für die erste Erinnerung infrage kommen. Wähle zwei Kunden, deren letzte Bestellungen den gewählten Versandstatus an unterschiedlichen Tagen erreicht haben. Alle anderen Bedingungen sollen bei beiden erfüllt sein.

[doc-example]
Du wählst 90 Tage Wartezeit. Eine Bestellung wurde vor 95 Tagen verschickt, die andere vor 80. Beide Käufer erfüllen die übrigen Bedingungen. Welche Adresse erwartest du heute im Simulationsergebnis?
[/doc-example]

[doc-steps]
[doc-step]
**Zwei Testbestellungen aussuchen**

Suche zwei Kunden, deren letzte Bestellung noch den Versandstatus hat. Bei der einen Bestellung liegt der Statuswechsel 95 Tage zurück, bei der anderen 80. Beide erfüllen die übrigen Bedingungen und haben die erste Erinnerung noch nicht erhalten. Notiere, welche E-Mail-Adresse zu welcher Bestellung gehört.
[/doc-step]
[doc-step]
**Zeitraum und Postfach festlegen**

Öffne unter **Kampagnen → Automatisierung → MailBeez Flows** den Flow [Inaktive Kunden zurückgewinnen](/mailbeez/winback_advanced). Wähle unter **Bestell-Status** deinen Versandstatus. Setze **Alter der letzten Bestellung (Status)** auf 90 und **Höchst-Alter der Bestellung** auf 120 Tage. Für den Test genügt eine E-Mail ohne Gutschein.

Wähle oben rechts **Simulation**. Für eine Kopie der Einladung in deinem Postfach prüfe die [Simulationsadresse und den Versand von Kopien](/configbeez/config_simulation).
[/doc-step]
[doc-step]
**Empfängerauswahl prüfen**

Starte den Flow in der Simulation. Vergleiche das Ergebnis mit dem Tag, an dem die letzte Bestellung den Versandstatus erreicht hat.

- **Vor 80 Tagen** — Für die erste Erinnerung ist es zu früh. Sie wird nach 90 Tagen fällig.
- **Vor 95 Tagen** — Das ist dein Testkunde. Die Erinnerung ist fällig und die Bestellung liegt innerhalb des Rückblicks von 120 Tagen.
- **Vor 125 Tagen** — Diese Bestellung liegt außerhalb des Rückblicks. Hast du einen solchen Fall im Testshop, sollte dieser Käufer im Ergebnis fehlen.

Fehlt der Käufer, dessen Bestellung vor 95 Tagen den Versandstatus erreicht hat, prüfe das Datum des Statuswechsels, die letzte Bestellung und frühere Aussendungen an diese Adresse. Kontrolliere Betreff und Link zur Nachbestellung in der E-Mail-Kopie.
[/doc-step]
[doc-step]
**Den geplanten Lauf prüfen**

Mit der manuellen Simulation hast du die Auswahl getestet. Wie du Zeitplan, Versandmodus und die erste Aussendung prüfst, liest du unter [Den ersten Lauf prüfen](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen).
[/doc-step]
[/doc-steps]
