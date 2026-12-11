---
# http://learn.getgrav.org/content/headers
title: "Kunden zurückgewinnen"
module_subtitle: "Inaktive Kunden zurückgewinnen"
slug: winback_advanced
routes:
    aliases:
        - /dokumentation/mailbeez/coupon_winback
        - /dokumentation/mailbeez/coupon_powerpack
        - /dokumentation/mailbeez/gutschein-kampagne-verschicken
# menu: Kundenrückgewinnung Profi
date: 09-08-2011
published: true
publish_date: 09-08-2011
# unpublish_date: 09-08-2011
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
    tag: [pro, coupon, "Kundenrückgewinnung", "Inaktive Kunden", "Inaktive Kunden zurückgewinnen"]
module:
    plans_position: after_guide
    code: 'winback_advanced'
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    mc_ready: true
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/09/icon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '179 EUR'
    title_en: 'Winback Advanced'
    teaser_en: 'the ultimate winback machine'
    title_de: 'Kundenrückgewinnung Profi'
    teaser_de: 'Das Profi-Modul zur aktiven Kundenrückgewinnung - mehrstufig mit Gutscheinen'
    author: 'MailBeez.com'
# added collection selector

author:
    name: admin
metadata:
    author: admin
#      description: Your page description goes here
#      keywords: HTML, CSS, XML, JavaScript
#      robots: noindex, nofollow
#      og:
#          title: The Rock
#          type: video.movie
#          url: http://www.imdb.com/title/tt0117500/
#          image: http://ia.media-imdb.com/images/rock.jpg
#  cache_enable: false
#  last_modified: true
---

<span id="beispiel-kaffee-nachbeste"></span>

MailBeez schreibt Kunden an, die schon länger nicht bestellt haben. Du legst fest, wie lange MailBeez wartet und wie viele Erinnerungen folgen. Eine neue Bestellung beendet die Erinnerungen.

[doc-example]
Eine Stammkundin bestellt sonst alle zwei Monate Espressobohnen. Diesmal sind drei Monate vergangen. „Brauchst du wieder Kaffee?“ steht in der ersten E-Mail, mit einem Link direkt zu den Bohnen. Zwei Wochen später kann eine zweite E-Mail einen [Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) enthalten.
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Inaktive Kunden zurückgewinnen** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Bestellungen und Zeitraum auswählen**

- **Bestell-Status**<br>
  Der Status, den dein Shop beim Versand vergibt. Du kannst mehrere auswählen.
- **Alter der letzten Bestellung (Status)**<br>
  Wie lange MailBeez wartet, zum Beispiel 90 Tage.
- **Höchst-Alter der Bestellung**<br>
  Wie weit der erste Lauf zurückblickt, zum Beispiel 120 Tage. Siehe [unten](#wer-kommt-fuer-die-erste-).
[/doc-step]
[doc-step]
**Anzahl der E-Mails festlegen**

Wähle unter **Prozess-Ablauf - Anzahl an Aktivierungsversuchen (1-Loop)** den Ablauf.

| Option | Was passiert |
| --- | --- |
| **1 Schritt** | Eine E-Mail |
| **2 Schritte** | Eine zweite E-Mail nach **Verzögerung der Zweiten Aktivierung**, gezählt ab der ersten E-Mail |
| **3 Schritte** | Eine dritte E-Mail nach **Verzögerung der Dritten Aktivierung**, gezählt ab der zweiten |
| **Loop** | Drei E-Mails, danach eine wiederkehrende Erinnerung. **Verzögerung vor Start und Periode der Schleife** legt Wartezeit und Abstand fest. |

Für das Kaffeebeispiel wählst du **2 Schritte** mit 14 Tagen Verzögerung.
[/doc-step]
[doc-step]
**E-Mails schreiben**

Verlinke in der ersten E-Mail direkt die Bohnen. Für einen Gutschein in der zweiten wähle eine Vorlage unter **Gutschein Vorlage - Zweite Aktivierung**.

Mit **Live Content** im Editor zeigst du jedem Kunden passende Produkte. MailBeez wählt sie beim Versand aus.
[/doc-step]
[/doc-steps]

<span id="den-ersten-lauf-pruefen"></span>

Bevor du den Flow einschaltest, prüfe den [ersten Lauf](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen) oder [teste ihn mit zwei Bestellungen](/tutorials-und-rezepte/rueckgewinnung-testen).

<span id="wer-kommt-fuer-die-erste-"></span>

## Wie weit der erste Lauf zurückblickt

Beim Einschalten sind manche Kunden schon überfällig. Der Rückblick bestimmt, wie viele davon der erste Lauf erfasst.

| Wartezeit | Rückblick | Der erste Lauf erfasst |
| --- | --- | --- |
| 90 Tage | 120 Tage | Kunden, die bis zu 30 Tage überfällig sind |
| 90 Tage | 100 Tage | Kunden, die bis zu 10 Tage überfällig sind |

Danach kommen Kunden bei jedem Lauf hinzu, sobald sie 90 Tage erreichen. Niemand erhält dieselbe Erinnerung zur selben Bestellung zweimal.

Übe das in der Academy: [Mit einem fertigen Flow Kunden zurückgewinnen](https://academy.mailbeez.com/de/courses/first-winback).

## Gut zu wissen

- Verschickst du auch Warenkorberinnerungen, beschränkt **Auf leeren Warenkorb prüfen?** die Rückgewinnung auf Kunden mit leerem Warenkorb.
- Folge-E-Mails brauchen ein Kundenkonto. Teste sie separat, wenn du Gastbestellungen annimmst.
- Für eine Erinnerung zu einem bestimmten Produkt, etwa einem Wasserfilter sechs Monate nach dem Maschinenkauf, verwende einen [eigenen Flow](/mailbeez/eigene-flows).

## Gutschein einrichten

Wähle für jede Erinnerung einen eigenen Gutschein und prüfe jeden Schritt in der Vorschau. Ohne Gutscheinvorlage lädt die E-Mail zum nächsten Besuch ein, ohne einen Rabatt zu versprechen.
