---
title: "Matomo-(Piwik-)Tracking"
module_subtitle: "Besuche aus Kampagnen-E-Mails in Matomo oder Piwik wiederfinden"
slug: config_analytics_piwik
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
# added collection selector

author:
    name: admin
metadata:
    author: admin
---

In Matomo erkennst du am Kampagnennamen und am Stichwort, welche MailBeez-Aussendung einen Besuch in deinem Shop ausgelöst hat. Beide Angaben stehen in der Zieladresse des E-Mail-Links.

1. Öffne **System → Konfiguration → Tracking-Codes** und prüfe die Einstellungen des installierten Anbieters.
2. Schicke dir eine Testmail und öffne einen Link zum Shop. Suche in der Zieladresse nach `pk_campaign` und `pk_kwd`. Der erste Parameter enthält den Kampagnennamen, der zweite das Stichwort. Mit diesen Werten kannst du den Besuch in Matomo nachschlagen.
3. Folge dem Link und kontrolliere die Kampagne in Matomo (Piwik). Die von MailBeez selbst erfassten Reaktionen beschreibt [Öffnungs- & Klick-Tracking](/configbeez/config_analytics).
