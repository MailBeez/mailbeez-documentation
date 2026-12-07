---
# http://learn.getgrav.org/content/headers
title: "Bestellstatus"
module_subtitle: "Über den Bestellstatus informieren"
slug: notification_order_status
date: 01-03-2013
published: true
publish_date: 01-03-2013
# unpublish_date: 01-03-2013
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
    tag: [pro, "Über den Bestellstatus informieren"]
module:
    plans_position: after_guide
    code: 'notification_order_status'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2013/03/icon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '49 EUR'
    title_en: 'Notification: Order Status Update'
    teaser_en: 'Notify your customers about an specific order status update, e.g. to send a delivery tracking link'
    title_de: 'Über den Bestellstatus informieren'
    teaser_de: 'Wähle, bei welchen Statusänderungen MailBeez deine Kunden per E-Mail informiert.'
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

MailBeez kann deine Kunden per E-Mail über jeden Bestellstatus in deinem Shop informieren. Du legst fest, welche Statusänderungen eine Nachricht auslösen und wie lange MailBeez mit dem Versand wartet.

[doc-example]
Ein Versandhändler wählt „Versendet“, um Kunden mitzuteilen, dass ihr Paket unterwegs ist. Eine Werkstatt wählt „Abholbereit“ und nennt in der E-Mail die Adresse und die Öffnungszeiten für die Abholung.
[/doc-example]

Für eine Anleitung zum gekauften Artikel eignet sich ein [eigener Flow mit Pflegetipps nach dem Versand](/mailbeez/eigene-flows#pflege-nach-dem-versand).

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Über den Bestellstatus informieren** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Auslöser und Wartezeit festlegen**

Wähle unter **Bestellungen mit diesem Status bearbeiten** einen oder mehrere Bestellstatus aus. Unter **Wartezeit nach dem Statuswechsel** legst du fest, wie viele Tage MailBeez vor dem Versand wartet. Wähle für **Höchstalter des Statuswechsels** einen längeren Zeitraum als die Wartezeit. Beim nächsten geplanten Lauf muss die Bestellung noch einen der gewählten Status haben und der Statuswechsel innerhalb dieses Zeitfensters liegen.
[/doc-step]
[doc-step]
**Den Status nach dem Versand bestimmen**

Unter **Bestellstatus nach dem Versand** entscheidest du, ob die Bestellung ihren Status behält, nachdem MailBeez die E-Mail verschickt hat. Soll sie einen anderen Status erhalten, wähle **Status ändern** und dann unter **Neuer Bestellstatus** den gewünschten Status.
[/doc-step]
[doc-step]
**Die Benachrichtigung testen**

Setze eine Bestellung im Testshop auf einen der ausgewählten Status. Prüfe nach dem Versand, ob die E-Mail den neuen Stand verständlich erklärt und ob dein Shop zum selben Statuswechsel bereits eine eigene Nachricht verschickt. Öffne anschließend die Bestellung und prüfe, ob sie den erwarteten Status hat.
[/doc-step]
[/doc-steps]

Für Änderungen eines voraussichtlichen Liefertermins nutze [Bei Lieferrückstand informieren](/mailbeez/notification_backorder).
