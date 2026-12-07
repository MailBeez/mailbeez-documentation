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

MailBeez gratuliert Kunden zum Jahrestag der Registrierung im Shop. Das Registrierungsdatum bestimmt den Jahrestag. MailBeez prüft, ob der Gruß für das jeweilige Jahr bereits verschickt wurde.

[doc-example]
Am 12. Juni ist es ein Jahr her, dass eine Kundin in deinem Teeshop ein Konto eröffnet hat. MailBeez kann der Kundin zum Jahrestag automatisch einen Gruß schicken. Ein paar persönliche Worte des Dankes können genügen. Wenn du möchtest, kannst du auch einen Rabatt auf die nächste Dose Tee anbieten.
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Zum Kundenjubiläum gratulieren** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Den Tag für den Gruß wählen**

Trage für den Jahrestag selbst unter **Versand vor dem Jahrestag der Registrierung** eine 0 ein. Mit dem Wert 3 darf MailBeez den Gruß bis zu drei Tage früher verschicken. **Nachträgliche Glückwünsche zulassen** gibt dem nächsten geplanten Lauf Zeit, einen verpassten Jahrestag nachzuholen. Wähle den Zeitraum passend zum Text.
[/doc-step]
[doc-step]
**Einen Jubiläumsrabatt einrichten**

Möchtest du zum Jahrestag einen Rabatt anbieten, braucht dein Shop ein Gutscheinsystem. Wähle unter **Gutschein Vorlage** die [Vorlage für das Angebot](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine). Soll der Gutschein zwei Wochen gelten, trage unter **Gültigkeit des Gutscheins** 14 Tage ein. Die Frist zählt ab dem Versand. Erwähne einen Mindestbestellwert oder andere Bedingungen aus der Vorlage.
[/doc-step]
[doc-step]
**Jahrestag und Gutschein prüfen**

Nutze ein Konto, dessen Jahrestag im Versandzeitraum liegt. Vergleiche den Gruß mit dem Registrierungsdatum und prüfe den ausgestellten Code unter [Gutscheine](/content/coupons).
[/doc-step]
[/doc-steps]

## Den Jubiläumsgruß vorhersagen

[doc-example]
Lea hat ihr Shopkonto am 12. Juni letzten Jahres eröffnet. Sam registriert sich am 12. Juni dieses Jahres vor dem Nachmittagslauf. Beide dürfen E-Mails erhalten. Der Flow läuft täglich. Für den Versand vor und nach dem Jahrestag sind jeweils 0 Tage eingestellt. Beide haben dieses Jahr noch keinen Jubiläumsgruß bekommen. Welche Adresse erwartest du am 12. Juni? Wann ist das erste Jubiläum des anderen Kontos?
[/doc-example]

Leas Konto besteht am 12. Juni seit einem Jahr. Sam hat das erste Jubiläum am 12. Juni **nächsten Jahres**. Für den Test benötigst du ein Konto, das heute vor einem Jahr eröffnet wurde, und eines von heute. Starte den Flow im [Simulationsmodus](/configbeez/config_simulation) und vergleiche die ausgewählte Adresse mit den Registrierungsdaten. Nur das Konto aus dem Vorjahr sollte erscheinen.

[Zwei Kundenkonten in der Academy vergleichen](https://academy.mailbeez.com/de/courses/celebrate-customer-anniversaries/compare-accounts).

Lässt du nachträgliche Grüße zu, passt „Danke für ein Jahr mit uns“ auch dann, wenn die E-Mail ein paar Tage später eintrifft.

## Gutschein einrichten

Soll die Kundin nur einen Gruß erhalten, lasse die Gutscheinvorlage leer. Lies die Vorschau und prüfe, ob der Text auch ohne Angebot passt.
