---
# http://learn.getgrav.org/content/headers
title: "Nachbestellung"
module_subtitle: "Zur Nachbestellung einladen"
slug: reorder_advanced
routes:
    aliases:
        - /dokumentation/mailbeez/coupon_reorder
        - /dokumentation/mailbeez/gutschein-wiederbestellen
# menu: Gutschein: Wiederbestellen
date: 15-08-2011
published: true
publish_date: 15-08-2011
# unpublish_date: 15-08-2011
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
    tag: [pro,coupon, "Zur Nachbestellung einladen"]
module:
    plans_position: after_guide
    code: 'reorder_advanced'
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/coupon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '99 EUR'
    title_en: 'Reorder Advanced'
    teaser_en: 'Say thanks to your customers, and send them a reorder coupon towards their next purchase'
    title_de: 'Gutschein für die nächste Bestellung'
    teaser_de: 'Lade Kunden kurz nach dem Kauf zu einer weiteren Bestellung ein. Ein persönlicher Gutschein kann ihnen die Entscheidung erleichtern.'
    author: 'MailBeez.com'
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

Kurz nach einem Einkauf sind Kunden oft offen für eine weitere Bestellung. Vielleicht fehlt ihnen noch passendes Zubehör, vielleicht haben sie schon einen anderen Artikel im Auge. MailBeez lädt sie wenige Tage nach dem Versand ihrer letzten Bestellung per E-Mail wieder in deinen Shop ein. Mit einem persönlichen Gutschein kannst du ihnen die Kaufentscheidung erleichtern.

[doc-example]
Eine Kundin kauft in deinem Fahrradshop einen Helm. Fünf Tage nach dem Versand bedankst du dich per E-Mail für ihren Einkauf und schickst ihr einen Gutschein über fünf Euro. Den kann sie zum Beispiel für das Rücklicht einlösen, das ihr beim Stöbern gefallen hat.
[/doc-example]

Für eine Erinnerung an den nächsten Kauf eines Verbrauchsartikels richtest du einen [eigenen Flow](/mailbeez/eigene-flows) ein. Dort kannst du Käufer eines bestimmten Produkts oder einer Produktkategorie auswählen und die Wartezeit auf den üblichen Verbrauch abstimmen. Das Beispiel [Bohnen nachbestellen](/tutorials-und-rezepte/e-mails-nach-dem-kauf#bohnen-nachbestellen) zeigt, wie das für einen Kilobeutel Kaffee funktioniert.

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Zur Nachbestellung einladen** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

<span id="passende-bestellungen-fue"></span>
<span id="diese-einstellungen-sind-"></span>

[doc-steps]
[doc-step]
**Die Wartezeit ab Versand festlegen**

Wähle unter **Bestell-Status** den Status, den dein Shop beim Versand setzt. Trage unter **Wartezeit nach dem Statuswechsel** für das Beispiel fünf Tage ein. Wähle für **Höchstalter des Statuswechsels** einen längeren Zeitraum, etwa zehn Tage. Hat der Kunde inzwischen wieder bestellt, entfällt die Einladung zur früheren Bestellung.
[/doc-step]
[doc-step]
**Festlegen, wer die Einladung erhält**

Unter **Bestell-Status für Mindest-Anzahl an Bestellungen** wählst du, welche Bestellungen zählen. Wähle für das Beispiel deinen Versandstatus und setze **Mindest-Anzahl Bestellung** auf eins. So können auch Erstkäufer die E-Mail erhalten. Möchtest du Kunden erst nach dem zweiten Einkauf einladen, setze die Mindestanzahl auf zwei. Für das Limit pro Kunde zählen auch Einladungen ohne Gutschein.
[/doc-step]
[doc-step]
**Gutschein und Warenkorb berücksichtigen**

Möchtest du einen [persönlichen Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) mitschicken, wähle unter **Gutschein Vorlage** die passende Vorlage. Für eine Einladung ohne Rabatt lässt du die Vorlage frei. Aktiviere **Leeren Warenkorb voraussetzen**, wenn Kunden mit Artikeln im Warenkorb bereits eine eigene Erinnerung erhalten.
[/doc-step]
[/doc-steps]

Vergleiche zwei Kunden, deren erste Bestellung vor sechs Tagen den Versandstatus erreicht hat. Wer seitdem nichts mehr bestellt hat, sollte in der Empfängerliste stehen. Wer gestern erneut bestellt hat, sollte dort fehlen. Prüfe bei einer Einladung mit Gutschein auch den Code und die Gültigkeit in der Testmail.
