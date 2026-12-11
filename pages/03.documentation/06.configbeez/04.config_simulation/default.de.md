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

Im Simulationsmodus testest du MailBeez mit echten Shopdaten, ohne deinen Kunden eine E-Mail zu schicken.

## Simulation und Produktiv

Den aktuellen Modus siehst du oben rechts in MailBeez. Über das Menü dort wechselst du jederzeit.

- **Simulation**<br>
  MailBeez wählt Kunden aus und erstellt jede E-Mail mit echten Daten. Deine Kunden erhalten nichts. Sind Simulationskopien aktiviert, gehen die E-Mails an deine Simulationsadresse.
- **Produktiv**<br>
  MailBeez verschickt die E-Mails an die ausgewählten Kunden.

> [!TIP]
> Um den Versand an Kunden sofort zu stoppen, wechsle auf **Simulation**. Bereits an den Versanddienst übergebene E-Mails lassen sich nicht zurückholen.

## Einen Lauf testen

1. Öffne **System → Konfiguration → Simulationsmodus**.
2. Trage unter **Empfänger für Simulationen** dein Testpostfach ein und aktiviere **Kopien bei Simulationen versenden**. Für automatische Läufe erlaube auch geplante Simulationen.
3. Starte den Lauf im Modus **Simulation**.
4. Öffne die E-Mail in deinem Testpostfach. Prüfe Anrede, Produkte und Links.

## Denselben Fall erneut testen

Ist das Simulationsprotokoll aktiviert, merkt sich MailBeez, wen es ausgewählt hat. Um dieselben Kunden erneut zu testen, wähle **Simulation zurücksetzen** neben dem Modus oben rechts. Damit löschst du die bisherigen Simulationsergebnisse. Beim nächsten Lauf prüft MailBeez die Empfänger erneut.

Übe das in der Academy: [Den ersten geplanten Lauf prüfen](https://academy.mailbeez.com/de/courses/first-winback/verify-first-scheduled-run).

## Gut zu wissen

- Ein Gutscheincode in einer Simulations-E-Mail kann im Shop einlösbar sein.

Probiere es mit [zwei Bestellungen im Rückgewinnungs-Flow](/tutorials-und-rezepte/rueckgewinnung-testen).
