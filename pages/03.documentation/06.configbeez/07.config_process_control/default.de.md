---
# http://learn.getgrav.org/content/headers
title: "Prozesskonfiguration"
module_subtitle: "Nach einem abgebrochenen Lauf aktive Versandprozesse prüfen"
slug: config_process_control
date: 26-03-2012
published: true
publish_date: 26-03-2012
# unpublish_date: 26-03-2012
template: docs
# theme: false
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [core, "Prozess Konfiguration"]
# added collection selector

author:
    name: admin
metadata:
    author: admin
---

Ein geplanter Versand scheint mittendrin stehen geblieben zu sein. Bevor du ihn erneut startest, schaue nach, ob MailBeez noch E-Mails verarbeitet. Die Prozesskontrolle verhindert, dass zwei Läufe gleichzeitig dieselbe Arbeit übernehmen.

Ist der Lauf abgeschlossen, obwohl keine E-Mail verschickt wurde? Das kann vorkommen, wenn kein Kunde die Bedingungen erfüllt.

Öffne **System → Konfiguration** und wähle **Prozess Konfiguration**.

Vergleiche den letzten Start- und Abschlusszeitpunkt. Fehlt eine Kampagnen-E-Mail, suche unter [Versand & Status](/sending-status) nach einem Versandprotokolleintrag, bevor du einen weiteren Lauf startest.
