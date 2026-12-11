---
# http://learn.getgrav.org/content/headers
title: "Kundenjubiläum"
module_subtitle: "Zum Kundenjubiläum gratulieren"
slug: coupon_anniversary
# menu: Jahrestags-Email mit Gutschein
date: 26-05-2021
published: true
publish_date: 26-05-2021
# unpublish_date: 26-05-2021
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
    tag: [pro,coupon, "Zum Kundenjubiläum gratulieren"]
module:
    plans_position: after_guide
    mc_ready: true
    code: 'coupon_anniversary'
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/coupon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '99 EUR'
    title_en: 'anniversary Coupon'
    teaser_en: ''
    title_de: 'Gutschein zum Jahrestag'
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

Ein Jahr nachdem ein Kunde sein Konto in deinem Shop eröffnet hat, kann MailBeez ihm zum ersten Mal per E-Mail gratulieren. Für jedes Jahr verschickt MailBeez den Gruß nur einmal.

[doc-example]
Eine Kundin hat am 12. Juni vor einem Jahr ein Konto in deinem Teeshop eröffnet. An diesem Tag bekommt sie ein kurzes Dankeschön, vielleicht mit Rabatt auf die nächste Dose Tee.
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Zum Kundenjubiläum gratulieren** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Den Tag für den Gruß wählen**

- **Versand vor dem Jahrestag der Registrierung**<br>
  0 für den Tag selbst, 3 für bis zu drei Tage früher.
- **Nachträgliche Glückwünsche zulassen**<br>
  Ein späterer Lauf holt einen verpassten Jahrestag nach.

Wähle den Zeitraum passend zum Text.
[/doc-step]
[doc-step]
**Einen Jubiläumsrabatt einrichten**

Unterstützt dein Shop Gutscheine, wähle unter **Gutschein Vorlage** eine [Vorlage](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) und lege unter **Gültigkeit des Gutscheins** die Laufzeit fest, zum Beispiel 14 Tage ab Versand. Nenne einen Mindestbestellwert oder andere Bedingungen.
[/doc-step]
[doc-step]
**Jahrestag und Gutschein prüfen**

Nutze ein Konto, dessen Jahrestag im Versandzeitraum liegt. Vergleiche den Gruß mit dem Registrierungsdatum und prüfe den ausgestellten Code unter [Gutscheine](/content/coupons).
[/doc-step]
[/doc-steps]

## Mit zwei Testkonten prüfen

Nutze zwei Testkonten mit heutigem Registrierungsdatum: eines vom letzten Jahr, eines von diesem Jahr. Starte den Flow im [Simulationsmodus](/configbeez/config_simulation). Nur das Konto vom letzten Jahr sollte erscheinen. Das andere hat sein erstes Jubiläum nächstes Jahr.

Übe das in der Academy: [Ein passendes Konto für den Test wählen](https://academy.mailbeez.com/de/courses/celebrate-customer-anniversaries/compare-accounts).

## Gut zu wissen

Lässt du nachträgliche Grüße zu, wähle einen Text wie „Danke für ein Jahr mit uns“, der auch ein paar Tage später passt.

## Gutschein einrichten

Soll die Kundin nur einen Gruß erhalten, lass die Gutscheinvorlage leer. Lies die Vorschau und prüfe, ob der Text auch ohne Angebot passt.
