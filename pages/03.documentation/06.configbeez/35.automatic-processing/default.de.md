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

MailBeez verschickt fällige E-Mails beim nächsten Versandlauf. Wenn du MailBeez selbst hostest, kannst du dafür einen Cronjob beim Hoster oder die Erweiterung **Versand bei Besuch** nutzen. Bei gehosteten Konten kümmert sich MailBeez Services um die Versandläufe.

## Cronjob beim Hoster einrichten

Öffne **System → Konfiguration → Automatische Verarbeitung**. Ein Cronjob startet die Verarbeitung auch dann, wenn niemand den Shop besucht.

1. Öffne **Cronjobs beim Hoster** und suche **Cronjob-URL**. Die Adresse gilt für diesen Shop und enthält den Token, mit dem der Zeitplaner die Verarbeitung starten kann.
2. Richte bei deinem Hoster einen Cronjob ein, der diese URL regelmäßig per HTTP GET aufruft. Wähle einen vom Hoster unterstützten Abstand, der zu den Versandfenstern deiner Module passt.
3. Sieh nach dem ersten geplanten Lauf unter [Versand & Status](/sending-status) nach den erwarteten Nachrichten. Erfüllt kein Empfänger die Bedingungen, kann ein Lauf ohne Versand enden.

## Shopbesuche als Auslöser nutzen

1. Öffne **System → Erweiterungen** und wähle unter **Versand und Zeitplanung** die Erweiterung **Versand bei Besuch**.
2. Lege unter **Konfigurieren** den **Mindestabstand bei Shopbesuchen (Stunden)** fest.
3. Nach Ablauf dieser Zeit startet der nächste Shopbesuch einen Lauf. Ohne Besuche wartet die Verarbeitung.

Siehe [Versand bei Besuch einrichten](/configbeez/config_cron_simple).

Wochentage und Uhrzeiten für einzelne Flows legst du unter [Versandzeiten je Modul festlegen](/configbeez/config_cron_advanced) fest.

Übe das in der Academy: [Versandzeiten für ein Modul festlegen](https://academy.mailbeez.com/de/courses/schedule-a-module).
