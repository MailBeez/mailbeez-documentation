---
# http://learn.getgrav.org/content/headers
title: "Geburtstagsgrüße"
module_subtitle: "Kunden einmal im Jahr an ihrem Geburtstag gratulieren"
slug: birthday
# menu: Geburtstags-Email
date: 22-05-2010
published: true
publish_date: 22-05-2010
# unpublish_date: 22-05-2010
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
    tag: [core, "Geburtstags Glückwünsche"]
module:
    code: 'birthday'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2010/06/birthday_cake_112.png'
    pro: ''
    cert: ''
    price: ''
    title_en: 'Birthday Greetings'
    teaser_en: ''
    title_de: 'Geburtstags Glückwünsche'
    teaser_de: 'Erinnere den Geburtstag deiner Kunden und sende Glückwünsche'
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

[doc-callout type="note" title="Früheres Kampagnenmodul"]
Richtest du einen Geburtstagsgruß in V5 ein, wähle den [Geburtstagsflow](/mailbeez/coupon_birthday). Hier findest du die Einstellungen für das frühere Modul. [Referenz für ältere Versionen](/legacy).
[/doc-callout]

Soll dein Gruß am Geburtstag selbst ankommen, oder darf er schon ein paar Tage vorher kommen, damit noch Zeit zum Einlösen eines Gutscheins bleibt? Für einen Gruß am Geburtstag brauchst du ein Kundenkonto mit Geburtsdatum und ein passendes Versandfenster. Mit einem größeren Zeitfenster sind auch frühere oder nachträgliche Grüße möglich.

Verschickt dein Team Geburtstagsgrüße nur werktags, entscheide zuerst, ob du zu einem Geburtstag am Samstag noch am Montag gratulieren möchtest.

Soll der Gruß nur am Geburtstag ankommen, setze beide Tageswerte auf `0`. Prüfe die Vorschau mit einem Kundenprofil, das ein Geburtsdatum enthält.

<span id="diese-einstellungen-sind-"></span>

## Zeitraum für Geburtstagsgrüße festlegen

- **Zeitraum vor Geburtstag**<br>
  Tage vor dem Geburtstag. Mit `0` beginnt das Zeitfenster am Geburtstag.
- **Zeitraum nach dem Geburtstag**<br>
  Letzter Tag für einen nachträglichen Gruß. Mit `0` endet das Zeitfenster am Geburtstag.
- **Google Analytics Integration**<br>
  Aktiviere Kampagnenparameter an den Links dieses Moduls.
- **Google Analytics Umschreib-Modus**<br>
  Wähle, welche Links diese Parameter erhalten.
