---
# http://learn.getgrav.org/content/headers
title: "AUSGEZEICHNET.org"
module_subtitle: "Um Bewertungen auf AUSGEZEICHNET.org bitten"
slug: ausgezeichnet_advanced
# menu: Ausgezeichnet.org Profi
date:  25-04-2016
published: true
publish_date:  25-04-2016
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
    tag: [pro, "Um Bewertungen auf AUSGEZEICHNET.org bitten"]
    
module:
    plans_position: after_guide
    code: 'ausgezeichnet_advanced'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2013/06/top_64.png'
    pro: 'pro'
    cert: 'true'
    price: '99 EUR'
    title_en: 'Ausgezeichnet.org Advanced'
    teaser_en: 'Advanced Features: Delay for international orders, multiple Order status, recognition of regular customers'
    title_de: 'Ausgezeichnet.org Profi'
    teaser_de: 'Profi-Features: Verzögerung für internationale Bestellungen, Stammkunden-Erkennung und mehr'
    author: 'MailBeez.com'    

author:
    name: admin
metadata:
    author: admin

---

MailBeez lädt Käufer ein, deinen Shop auf AUSGEZEICHNET.org zu bewerten. Wähle die Wartezeit so, dass die Bestellung voraussichtlich angekommen ist, wenn die E-Mail den Käufer erreicht.

[doc-example]
Wenn du Keramikschüsseln verschickst, macht es für den Zeitpunkt deiner Bewertungsanfrage einen Unterschied, ob das Paket im Land bleibt oder über die Grenze geht. Eine Woche nach Versand sind die Schüsseln beim ersten Käufer vielleicht schon ausgepackt, während das Auslandspaket noch unterwegs ist. Stimme die Einladung zur Shopbewertung auf AUSGEZEICHNET.org auf die jeweilige Lieferzeit ab.
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Um Bewertungen auf AUSGEZEICHNET.org bitten** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

<span id="lieferzeit-bei-der-einlad"></span>
<span id="diese-einstellungen-sind-"></span>

[doc-steps]
[doc-step]
**Die Bewertungsseite zuordnen**

Trage **Ihre Domain** und **Ihre PIN** aus demselben AUSGEZEICHNET.org-Konto ein. Aus beiden Werten entsteht der Bewertungslink. Öffne ihn in einer Vorschau und prüfe den Namen deines Keramikshops.
[/doc-step]
[doc-step]
**Den Versand für Inland und Ausland planen**

Wähle unter **Bestell-Status für Bewertungen** deinen Versandstatus. Trage unter **Wartezeit nach dem Statuswechsel** sieben und unter **Zusätzliche Wartezeit bei Auslandslieferungen** vier zusätzliche Tage ein. Dann ist die Einladung bei einer Inlandslieferung nach sieben Tagen fällig, bei einer Auslandslieferung nach elf. Wähle für **Höchstalter des Statuswechsels** einen längeren Zeitraum als die erste Wartezeit.
[/doc-step]
[doc-step]
**Abstand zwischen Einladungen lassen**

Unter **Mindestabstand zwischen Einladungen** legst du den Abstand für verschiedene Bestellungen desselben Käufers fest. Nutzt du auch Google-Bewertungen, entscheide vor der Aktivierung beider Flows, welcher Dienst für welche Bestellung zum Einsatz kommt.
[/doc-step]
[/doc-steps]

Wie du passende Bestellungen auf die Dienste aufteilst, zeigt [Einladungen verteilen](/filterbeez/filter_check_routing).
