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

Im Simulationsmodus kannst du prüfen, welche Kontakte ein Flow auswählt. Wenn du Simulationskopien aktivierst, kannst du auch die vorbereitete E-Mail in deinem Testpostfach lesen.

[doc-example]
Für einen Geburtstagsgruß wählst du ein Testprofil, dessen Geburtstag im Versandzeitraum liegt. In der Kopie siehst du die Anrede und, falls eingerichtet, den persönlichen Gutschein.
[/doc-example]

Öffne **System → Konfiguration → Simulationsmodus**.

1. Prüfe den Modus für den Lauf, den du testen möchtest. Für geplante Läufe gilt der dort eingestellte Versandmodus.
2. Möchtest du eine Kopie im Postfach erhalten, aktiviere **Kopien bei Simulationen versenden** und prüfe **Empfänger für Simulationen**. Sind Kopien ausgeschaltet, bleibt das Postfach leer. Die ausgewählten Empfänger findest du im Simulationsergebnis.
3. Prüfe in der Kopie Anrede, Links und Gutschein anhand des Testprofils. Simulierte E-Mails und Gutscheine sind gekennzeichnet. Ein solcher Gutschein kann im Shop trotzdem einlösbar sein.
4. Schließe die Prüfung ab, bevor du die Simulation neu startest. Beim Neustart werden ihre aufgezeichneten Daten gelöscht.

Eine vollständige Prüfung mit bekannten Bestellungen findest du unter [Rückgewinnung testen](/tutorials-und-rezepte/rueckgewinnung-testen).
