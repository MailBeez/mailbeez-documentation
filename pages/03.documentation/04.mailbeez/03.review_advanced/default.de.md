---
# http://learn.getgrav.org/content/headers
title: "Produktbewertungen"
module_subtitle: "Um Produktbewertungen bitten"
slug: review_advanced
# menu: Produktbewertungen Profi - mit Autologin
date: 21-06-2011
published: true
publish_date: 21-06-2011
# unpublish_date: 21-06-2011
template: docs
# theme: false
visible: true
routes:
    aliases:
        - /dokumentation/mailbeez/review_reminder
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro, "Um Produktbewertungen bitten"]
module:
    plans_position: after_guide
    mc_ready: true
    code: 'review_advanced'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/08/star_plus.png'
    pro: 'pro'
    cert: 'true'
    price: '109 EUR'
    title_en: 'Review Advanced - with Autologin'
    teaser_en: 'boost you reviews - with autologin and multiple reminders'
    title_de: 'Produktbewertungen Profi'
    teaser_de: 'Optimiere die Bitte um Produktbewertung - mehrstufig mit Autologin'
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

MailBeez lädt Käufer per E-Mail ein, die Artikel aus ihrer Bestellung zu bewerten. Du legst fest, wie viele Tage nach dem Versand der Bestellung die Einladung fällig ist. Plane dabei Zeit für die Lieferung und das Ausprobieren ein.

Für die Einladung und jede weitere Erinnerung kannst du einen eigenen Text schreiben. Innerhalb einer E-Mail gilt dieser Text für alle Produkte. Hat der Kunde eine Mühle und Kaffeebohnen bestellt und die Bohnen schon bewertet, erscheint nur die Mühle in seiner Einladung.

[doc-example]
Eine Handmühle lässt sich erst nach ein paar Tassen Espresso beurteilen. Eine Woche nach der Lieferung kann der Käufer beschreiben, wie gut sich der Mahlgrad einstellen lässt.
[/doc-example]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Um Produktbewertungen bitten** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

<span id="zeitpunkt-fuer-einladung-"></span>
<span id="diese-einstellungen-sind-"></span>

[doc-steps]
[doc-step]
**Zeit zum Ausprobieren einplanen**

Wähle unter **Bestell-Status** deinen Versandstatus. Plane unter **Wartezeit nach dem Statuswechsel** Zeit für die Lieferung und das Ausprobieren ein, zum Beispiel zehn Tage. Diese Frist gilt für alle passenden Bestellungen. Gib unter **Höchstalter des Statuswechsels** an, wie weit der Flow zurückschauen soll. Wähle dafür einen größeren Wert als für die Wartezeit.
[/doc-step]
[doc-step]
**Einladung und Erinnerungen festlegen**

Formuliere die Einladung so, dass sie zu jedem Artikel passt, etwa „Hilf anderen bei der Auswahl. Bewerte einen Artikel aus deiner Bestellung.“

Wähle unter **Anzahl der E-Mails** eine E-Mail, wenn du nur einmal einladen möchtest. Für eine Erinnerung zählt **Wartezeit vor E-Mail 2** ab der ersten Nachricht und **Wartezeit vor E-Mail 3** ab der zweiten.
[/doc-step]
[doc-step]
**Das Bewertungsformular öffnen**

Öffne den Produktlink in einer Testeinladung und prüfe Artikel und Formular. Mit **Bewertungsformular ohne erneute Anmeldung öffnen** bestimmst du, ob sich der Käufer noch einmal anmelden muss. An einer Bestellung mit zwei Artikeln siehst du, welche davon in der E-Mail erscheinen.
[/doc-step]
[/doc-steps]

## Die erste Einladung vorhersagen

[doc-example]
Lea und Sam haben je eine Handmühle gekauft. Leas Bestellung hast du am 1. Juni auf **Versendet** gesetzt, Sams Bestellung am 4. Juni, jeweils am Vormittag. Der Flow wartet zehn Tage, schaut 30 Tage zurück und läuft jeden Nachmittag. Beide dürfen die Einladung erhalten. Keiner hat die Mühle schon bewertet oder eine Einladung bekommen. Welche Adresse erwartest du am 11. Juni? Wann ist die andere Einladung fällig?
[/doc-example]

Zähle ab dem Wechsel auf **Versendet**. Leas Einladung ist am 11. Juni fällig, Sams am 14. Juni. Für den Test in deinem Shop nimm zwei Bestellungen, die vor zehn beziehungsweise sieben Tagen auf **Versendet** gesetzt wurden. Starte den Flow im [Simulationsmodus](/configbeez/config_simulation), sobald die zehn Tage für die erste Bestellung verstrichen sind. Suche die erste Adresse unter den ausgewählten Empfängern. Für die zweite fehlen noch drei Tage.

Das Rezept [Bewertungseinladung planen](/kochbuch/optimierter-ablauf-bitte-um-bewertung) führt dich vom Versandstatus bis zum Formular. Wartet ein Käufer auf die E-Mail, prüfe den [geplanten Lauf](/quickstart/step-3-set-forget) und den [Versandeintrag](/sending-status).

Probiere die [Übung zum Versandzeitpunkt in der MailBeez Academy](https://academy.mailbeez.com/de/courses/ask-for-product-reviews/trace-invitation) aus. Wähle einen Shop und berechne, wann seine Käufer genug Zeit zum Ausprobieren hatten.
