---
# http://learn.getgrav.org/content/headers
title: BeezDesk CRM Integration
module_subtitle: "Shops verbinden und ihre Kundentickets in BeezDesk CRM einsehen"
slug: config_beezdesk
date: 22-03-2013
published: true
publish_date: 22-03-2013
# unpublish_date: 22-03-2013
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
    tag: [pro]
# added collection selector

author:
    name: admin
metadata:
    author: admin
module:
    code: 'config_beezdesk'
    category: [configbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2014/04/icon_32.png'
    pro: 'pro'
    cert: 'true'
---

[doc-callout type="note" title="Frühere Moduleinstellungen"]
Einstellungen in der aktuellen App findest du unter [System](/app-system). [Zur Referenz für ältere Versionen](/legacy).
[/doc-callout]

Dein Support betreut zwei Shops. Meldet sich ein Käufer wegen einer Lieferung, soll sein Team das passende Ticket finden können. Mit der früheren BeezDesk-Anbindung konntest du Anfragen aus mehreren Shops in einem Ticketsystem bearbeiten. Dafür brauchst du ein BeezDesk-Abo. Installiere MailBeez in jedem beteiligten Shop und wähle einen davon als Hauptshop (**Master**).

Notiere für jeden Shop die zugehörige BeezDesk-Abteilung. So kannst du die Zuordnung prüfen, wenn ein Ticket bei der falschen Abteilung ankommt.

## Installation

Installiere und aktualisiere das Modul mit dem MailBeez CloudLoader. Jeder Shop braucht einen eigenen API-Schlüssel.

1. Öffne deinen Kundenbereich auf <https://apps.mailbeez.de> und suche den API-Schlüssel für die jeweilige Shopdomain.
2. Fehlt die Domain, lege sie unter `Übersicht > Tarife > BeezDesk > Details zeigen > Domain hinzufügen` an und kopiere ihren API-Schlüssel.
3. Trage den Schlüssel im zugehörigen Shop unter `MailBeez > Konfiguration > MailBeez Cloudloader` ein. Prüfe, ob der passende Tarif in der Übersicht erscheint.

<span id="integration-in-das-admin-"></span>

### Kundenansicht in die Shopverwaltung einbinden

Öffne die [Anleitung für die Kundenansicht](/configbeez/config_customer_insight) und binde das Kundenpanel in die Shopverwaltung ein. Nach der Einrichtung von BeezDesk findest du die Kommunikationsfunktionen direkt im Panel.

### Cronjobs

#### BeezDesk-Serviceaufgaben

<span id="beezdesk-service-aufgaben"></span>

Bei der Installation erhältst du eine URL für die BeezDesk-Serviceaufgaben. Richte einen Cronjob ein, der diese URL regelmäßig aufruft, zum Beispiel alle fünf Minuten.

#### Synchronisierung von Nachrichten
Neue BeezDesk-Nachrichten erscheinen in der Shopverwaltung, sobald das Servicemodul sie abgerufen hat.

Prüfe unter `MailBeez > MailBeez Module`, ob die **BeezDesk Service Module** installiert sind.

Die URL für den Nachrichtenabgleich findest du im jeweiligen Modul. Ersetze im folgenden Beispiel `<shop-url>` durch die Adresse deines Shops.

`<shop-url>/mailhive.php?m=service_beezdesk_sync&ma=sync` 

Richte einen Cronjob ein, der diese URL alle fünf Minuten aufruft. Falls du die Cronjob-Einstellungen in deiner Hosting-Verwaltung nicht findest, frage beim Support deines Hosters nach.

> [!WARNING]
> Schreibe im folgenden Crontab-Befehl einen Rückstrich vor das `&`. So kommt auch der zweite URL-Parameter beim Modul an.

`wget -O - -q -t 1 <shop-url>/mailhive.php?m=service_beezdesk_sync\&ma=sync`

<span id="einbindung-des-kontakt-ch"></span>

### Kontakt- und Chat-Widget einbinden

> [!NOTE]
> Diesen Schritt brauchst du nur, wenn MailBeez in deinem Shopsystem nicht bereits integriert ist.

Füge diesen Code in die zu deinem Shopsystem passende Datei ein.

```
<?php
    if (defined('MAILBEEZ_BEEZDESK_CHAT_WIDGET_ID') && MAILBEEZ_BEEZDESK_CHAT_WIDGET_ID != '') {
        // Beezdesk Chat
        $beezdesk_button_id = MAILBEEZ_BEEZDESK_CHAT_WIDGET_ID;
        if (file_exists('mailhive/configbeez/config_beezdesk/includes/beezdesk_chat.php')) {
            include('mailhive/configbeez/config_beezdesk/includes/beezdesk_chat.php');
        }
        // Beezdesk Chat
    }
?>
```

<span id="zencart"></span>

#### Zen Cart
Verwende die Datei `/includes/modules/footer.php`.

<span id="andere-shop-systeme"></span>

#### Andere Shopsysteme
Verwende die Datei `/includes/footer.php`.

## Konfiguration

Bindest du einen einzelnen Shop an, wähle für ihn **Master**.

Bei mehreren Shops wählst du für den Hauptshop **Master** und für jeden weiteren Shop **Slave**.

Öffne dazu `MailBeez > Konfiguration > BeezDesk Anbindung`.

### Master

Richte im Hauptshop die Verbindung zu BeezDesk ein. Folge dazu den Einstellungen im Modul.

### Slave

Verbinde jeden weiteren Shop mit dem Hauptshop. Sobald die Verbindung steht, erscheint der neu angebundene Shop im Hauptshop zur Freigabe.

Gib den Shop dort frei und weise ihm die Abteilungen zu, die du zuvor in BeezDesk eingerichtet hast.
