---
# http://learn.getgrav.org/content/headers
title: "Geburtstagsgruß"
module_subtitle: "Zum Geburtstag gratulieren"
slug: coupon_birthday
# menu: Geburtstags-Email mit Gutschein
date: 26-10-2010
published: true
publish_date: 26-10-2010
# unpublish_date: 26-10-2010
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
    tag: [pro,coupon, "Zum Geburtstag gratulieren"]
module:
    plans_position: after_guide
    mc_ready: true
    code: 'coupon_birthday'
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/coupon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '99 EUR'
    title_en: 'Birthday Coupon'
    teaser_en: ''
    title_de: 'Gutschein zum Geburtstag'
    teaser_de: ''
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

Ist im Kundenprofil ein Geburtsdatum hinterlegt, kann MailBeez dem Kunden automatisch per E-Mail gratulieren. Du bestimmst, ob MailBeez am Geburtstag selbst oder schon einige Tage vorher gratuliert. Auf Wunsch kannst du einen Rabatt anbieten. Die Bestellhäufigkeit spielt dabei keine Rolle. MailBeez prüft, wer in diesem Jahr bereits einen Gruß erhalten hat.

[doc-example]
Du betreibst eine Confiserie und möchtest deinen Kunden zum Geburtstag gratulieren. MailBeez kann den Gruß automatisch verschicken. Wenn du dazu einen Rabatt auf Pralinen anbieten möchtest, schicke einen [persönlichen Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) mit. Sollen die Kunden ihre Pralinen schon für die Feier bestellen können, verschicke den Gruß ein paar Tage vorher.
[/doc-example]

Für die Planung einer Feier kannst du Kunden schon [30 Tage vor dem Geburtstag mit einem eigenen Flow anschreiben](/mailbeez/eigene-flows#30-tage-vor-der-feier).

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Zum Geburtstag gratulieren** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Den Versandtag festlegen**

Wähle unter **Versand vor dem Geburtstag** eine 0 für den Geburtstag selbst oder eine 3, wenn MailBeez den Gruß bis zu drei Tage vorher verschicken darf. Unter **Nachträgliche Glückwünsche zulassen** legst du fest, wie lange MailBeez nach dem Geburtstag noch gratulieren darf.
[/doc-step]
[doc-step]
**Den Geburtstagsrabatt festlegen**

Für einen Geburtstagsgutschein braucht dein Shop ein Gutscheinsystem. Wähle unter **Gutschein Vorlage** die Vorlage für den Rabatt auf Pralinen und lege unter **Gültigkeit des Gutscheins** die Laufzeit fest.

Für zwei Wochen trägst du 14 Tage ein. Die Frist beginnt mit dem Versand der E-Mail, auch wenn du schon vor dem Geburtstag gratulierst. Nenne das Ablaufdatum, damit der Kunde weiß, bis wann er bestellen kann.
[/doc-step]
[doc-step]
**Den Text mit einem Testprofil lesen**

Nutze für die Vorschau ein Profil mit passendem Geburtstag. „Heute ist dein Geburtstag“ passt zum Versand am Geburtstag selbst. Bei einem früheren Gruß funktioniert „Dein Geburtstagsrabatt auf Pralinen“ besser. Prüfe Code und Bedingungen unter [Gutscheine](/content/coupons).
[/doc-step]
[/doc-steps]

Möchtest du stattdessen an die Registrierung in deinem Shop anknüpfen, nutze [Zum Kundenjubiläum gratulieren](/mailbeez/coupon_anniversary).

## Gutschein einrichten

Lasse die Gutscheinvorlage leer, wenn du nur gratulieren möchtest. Mit Gutschein sollte die Vorschau neben deinem Gruß auch den Code und seine Einlösefrist zeigen.
