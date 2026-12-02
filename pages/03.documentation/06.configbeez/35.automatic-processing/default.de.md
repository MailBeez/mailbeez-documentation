---
title: "Automatische Verarbeitung"
module_subtitle: "Regelmäßige Verarbeitung für MailBeez auf dem eigenen Server einrichten"
slug: automatische-verarbeitung
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Damit MailBeez fällige E-Mails automatisch verschicken kann, braucht die Versandverarbeitung einen Auslöser. Wenn du MailBeez selbst hostest, kannst du dafür einen Cronjob beim Hoster oder die Erweiterung **Versand bei Besuch** nutzen. Bei gehosteten Konten startet MailBeez Services die Verarbeitung.

## Cronjob beim Hoster einrichten

Öffne **System → Konfiguration → Automatische Verarbeitung**. Ein Cronjob startet die Verarbeitung auch dann, wenn niemand den Shop besucht.

1. Öffne **Cronjobs beim Hoster** und suche **Cronjob-URL**. Die Adresse gilt für diesen Shop und enthält den Token, mit dem der Zeitplaner die Verarbeitung starten kann.
2. Richte bei deinem Hoster einen Cronjob ein, der diese URL regelmäßig per HTTP GET aufruft. Wähle einen vom Hoster unterstützten Abstand, der zu den Versandfenstern deiner Module passt.
3. Sieh nach dem ersten geplanten Lauf unter [Versand & Status](/sending-status) nach den erwarteten Nachrichten. Erfüllt kein Empfänger die Bedingungen, kann ein Lauf ohne Versand enden.

## Shopbesuche als Auslöser nutzen

Öffne **System → Erweiterungen** und wähle unter **Versand und Zeitplanung** die Erweiterung **Versand bei Besuch**. Lege unter **Konfigurieren** den **Mindestabstand bei Shopbesuchen (Stunden)** fest. Nach Ablauf dieser Zeit kann der nächste Shopbesuch einen Lauf starten. Bleiben die Besuche aus, wartet die Verarbeitung bis zum nächsten Besuch. [Versand bei Besuch einrichten](/configbeez/config_cron_simple)

Wochentage und Uhrzeiten für einzelne Flows legst du unter [Versandzeiten je Modul festlegen](/configbeez/config_cron_advanced) fest.
