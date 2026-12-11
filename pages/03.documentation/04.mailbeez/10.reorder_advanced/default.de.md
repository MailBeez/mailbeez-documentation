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
    teaser_de: 'Erinnere Kunden rechtzeitig an die nächste Bestellung. Ein persönlicher Gutschein kann ihnen die Entscheidung erleichtern.'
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

MailBeez erinnert Kunden eine festgelegte Zeit nach ihrer letzten Bestellung an die nächste. Du kannst einen [Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) mitschicken und festlegen, ob auch Erstkäufer ihn bekommen.

Um nur Käufer eines bestimmten Produkts zu erinnern, etwa einer Packungsgröße, richtest du einen [eigenen Flow nach Produkt](/tutorials-und-rezepte/e-mails-nach-dem-kauf#bohnen-nachbestellen) ein.

[doc-example]
Wenn du Hundefutter verkaufst, weißt du ungefähr, wie lange ein Sack reicht. Angenommen, Kunden bestellen etwa einmal im Monat einen Vier-Kilo-Sack. MailBeez erinnert sie 25 Tage nach dem Versand, damit der nächste Sack noch rechtzeitig ankommt.
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Zur Nachbestellung einladen** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

<span id="passende-bestellungen-fue"></span>
<span id="diese-einstellungen-sind-"></span>

[doc-steps]
[doc-step]
**Den Zeitpunkt der Erinnerung festlegen**

- **Bestell-Status**<br>
  Dein Versandstatus.
- **Wartezeit nach dem Statuswechsel**<br>
  Zum Beispiel 25 Tage.
- **Höchstalter des Statuswechsels**<br>
  Länger als die Wartezeit.

Eine neuere Bestellung ersetzt die ältere als letzte Bestellung des Kunden.
[/doc-step]
[doc-step]
**Festlegen, wer das Angebot erhält**

- **Bestell-Status für Mindest-Anzahl an Bestellungen**<br>
  Welche Bestellungen für die Mindestanzahl zählen.
- **Mindest-Anzahl Bestellung**<br>
  Zum Beispiel 2, um nur Wiederkäufern zu danken.
- **Maximale Anzahl an Erinnerungen pro Kunde**<br>
  Zählt jede Erinnerung, mit oder ohne Gutschein.
[/doc-step]
[doc-step]
**Die Nachricht an einer Bestellung prüfen**

Wähle das Angebot unter **Gutschein Vorlage** und prüfe Code und Gültigkeit in einer Testmail. Aktiviere **Leeren Warenkorb voraussetzen**, wenn Kunden mit Futter im Warenkorb bereits eine eigene Erinnerung erhalten.
[/doc-step]
[/doc-steps]

Um die Mindestanzahl von zwei Bestellungen zu testen, vergleiche einen Kunden mit zwei abgeschlossenen Bestellungen und einen mit nur einer. Nur der erste sollte in der Empfängerliste stehen.
