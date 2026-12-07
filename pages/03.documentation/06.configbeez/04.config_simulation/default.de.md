---
title: "Simulationsmodus"
module_subtitle: "Empfänger und personalisierte Kampagnen-E-Mails im Testpostfach prüfen"
slug: config_simulation
date: 28-09-2015
published: true
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [core]
author:
    name: admin
metadata:
    author: admin
---

Oben rechts in MailBeez siehst du den aktuellen Versandmodus. Öffne das Menü, um jederzeit zwischen **Simulation** und **Produktiv** zu wechseln.

- **Simulation:** MailBeez wählt die passenden Kunden aus und erstellt die E-Mails mit echten Daten aus deinem Shop. Wenn du Simulationskopien aktiviert hast, gehen die fertigen E-Mails an deine Simulationsadresse. Deine Kunden erhalten keine E-Mail.
- **Produktiv:** MailBeez verschickt die E-Mails an die ausgewählten Kunden. Prüfe den Modus oben rechts, bevor du einen Lauf startest.

**Versand im Notfall stoppen:** Wechsle oben rechts auf **Simulation**, wenn du weitere MailBeez-E-Mails an Kunden sofort unterbinden möchtest. Bereits an den Versanddienst übergebene E-Mails lassen sich damit nicht zurückholen. Wechsle zurück auf **Produktiv**, sobald der Kundenversand weiterlaufen soll.

## Einen Lauf prüfen und wiederholen

1. Öffne **System → Konfiguration → Simulationsmodus**. Trage unter **Empfänger für Simulationen** dein Testpostfach ein und aktiviere **Kopien bei Simulationen versenden**. Wenn du einen automatischen Lauf testen möchtest, erlaube auch geplante Simulationen.
2. Starte den Lauf im Modus **Simulation**. Im Testpostfach kannst du die fertige E-Mail mit Anrede, Produkten und Links prüfen. Enthält sie einen Gutschein, kann der Code im Shop einlösbar sein.
3. Wenn das Simulationsprotokoll aktiviert ist, zeichnet MailBeez die simulierten Sendungen auf. Möchtest du denselben Fall erneut testen, nutze die Schaltfläche **Simulation zurücksetzen** neben dem Modus oben rechts. Beim Zurücksetzen löscht MailBeez die bisherigen Simulationsergebnisse. Beim nächsten Lauf prüft MailBeez die Empfänger erneut.

Probiere es mit [zwei Bestellungen im Rückgewinnungs-Flow](/tutorials-und-rezepte/rueckgewinnung-testen).
