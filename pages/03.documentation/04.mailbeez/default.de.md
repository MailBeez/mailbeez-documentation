---
# http://learn.getgrav.org/content/headers
title: "Automatisierung"
slug: mailbeez
# menu: MailBeez
date: 21-05-2015
published: true
publish_date: 21-05-2010
# unpublish_date: 21-05-2010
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
    tag: []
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

## Anleitungen

MailBeez verschickt automatisch E-Mails, wenn Kunden zum Beispiel ein Konto eröffnen, einen Warenkorb zurücklassen oder länger nichts bestellen. Unter **Kampagnen → Automatisierung** findest du dafür fertige MailBeez Flows und kannst eigene Flows anlegen.

- [**MailBeez Flows**](#mailbeez-flows) bringen die Versandregeln für häufige Aufgaben schon mit. Wähle zum Beispiel **Inaktive Kunden zurückgewinnen** und passe Wartezeit und E-Mail an deinen Shop an.
- Mit [**Eigenen Flows**](/mailbeez/eigene-flows) legst du Zielgruppe, Auslöser und Ablauf selbst fest. So kannst du etwa Käufer eines bestimmten Kaffeemaschinenmodells sechs Monate nach dem Kauf an einen passenden Ersatzfilter erinnern.

Für eine Ankündigung an einem festen Termin kannst du einen [Newsletter](/mailbeez/newsletter) planen.

## Eigene Flows

Unter **Eigene Flows** kannst du auch den Inhalt einer Warenkorberinnerung auf bestimmte Artikel abstimmen. Das Tutorial [Warenkorberinnerungen nach Produkt gestalten](/tutorials-und-rezepte/warenkorberinnerungen-nach-produkt) zeigt dir, wie du die Zielgruppe auswählst.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/eigene-flows" title="Eigene Flows" new-tab="false" /]
[/doc-grid]

## MailBeez Flows

Welche Flows du im Shop siehst, hängt von den installierten Modulen ab.

### Konversion

Hilf Kunden bei der ersten Bestellung, erinnere an einen offenen Warenkorb oder an einen Gutschein, der bald abläuft.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/nopurchase_advanced" title="Erstkauf fördern" new-tab="false" /]
[doc-link-card href="/de/mailbeez/abandoned_cart_advanced" title="Warenkorberinnerung" new-tab="false" /]
[doc-link-card href="/de/mailbeez/coupon_expire" title="Gutschein läuft ab" new-tab="false" /]
[/doc-grid]

### Kundenlebenszyklus

Gratuliere zum Geburtstag oder zum Jahrestag der Registrierung in deinem Shop.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/coupon_birthday" title="Geburtstagsgruß" new-tab="false" /]
[doc-link-card href="/de/mailbeez/coupon_anniversary" title="Kundenjubiläum" new-tab="false" /]
[/doc-grid]

### Benachrichtigung

Halte Käufer über ihre Bestellung auf dem Laufenden oder erinnere sie an eine offene Zahlung.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/payment_inadvance_dunning" title="Vorkasse-Erinnerung" new-tab="false" /]
[doc-link-card href="/de/mailbeez/notification_order_status" title="Bestellstatus" new-tab="false" /]
[doc-link-card href="/de/mailbeez/notification_backorder" title="Lieferrückstand" new-tab="false" /]
[doc-link-card href="/de/mailbeez/payment_invoice_dunning" title="Offene Rechnungen" new-tab="false" /]
[/doc-grid]

### Einführung

Begrüße neue Kunden nach der Registrierung.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/create_account" title="Willkommensemail" new-tab="false" /]
[/doc-grid]

### Kundenbindung

Erinnere an eine Nachbestellung oder lade Kunden nach einer längeren Kaufpause wieder ein.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/winback_advanced" title="Kunden zurückgewinnen" new-tab="false" /]
[doc-link-card href="/de/mailbeez/reorder_advanced" title="Nachbestellung" new-tab="false" /]
[/doc-grid]

### Bewertungen & Feedback

<span id="bewertungsdienste"></span>Bitte Käufer um eine Produkt- oder Shopbewertung.
Shopbewertungen kannst du selbst sammeln oder über einen Bewertungsdienst einholen.

[doc-grid columns="2"]
[doc-link-card href="/de/mailbeez/review_advanced" title="Produktbewertungen" new-tab="false" /]
[doc-link-card href="/de/mailbeez/shoprating_advanced" title="Shopbewertungen" new-tab="false" /]
[doc-link-card href="/de/mailbeez/ausgezeichnet_advanced" title="AUSGEZEICHNET.org" new-tab="false" /]
[doc-link-card href="/de/mailbeez/googlereviews_advanced" title="Google-Bewertungen" new-tab="false" /]
[doc-link-card href="/de/mailbeez/idealo_advanced" title="idealo-Bewertungen" new-tab="false" /]
[doc-link-card href="/de/mailbeez/shopauskunft_advanced" title="Shopauskunft" new-tab="false" /]
[doc-link-card href="/de/mailbeez/shopvote_advanced" title="SHOPVOTE" new-tab="false" /]
[doc-link-card href="/de/mailbeez/trustedshops_advanced" title="Trusted Shops" new-tab="false" /]
[doc-link-card href="/de/mailbeez/trustpilot_advanced" title="Trustpilot" new-tab="false" /]
[/doc-grid]

<span id="automatisierungsmodule-installieren"></span>

## Automatisierung einrichten

1. Öffne **Kampagnen → Automatisierung → MailBeez Flows** und wähle den passenden Flow. Fehlt der Flow, klicke auf **Automation hinzufügen** und dann auf das Pluszeichen neben dem gewünschten Modul.
2. Prüfe, wer die E-Mail erhalten soll, welches Ereignis den Flow startet und wie lange er bis zum Versand wartet. Besteht der Flow aus mehreren E-Mails, gehe die Einstellungen für jede einzeln durch.
3. Kontrolliere den Inhalt und teste die E-Mail, bevor du den Flow für Kunden aktivierst.

## Passende Anleitung

[doc-grid columns="2"]
[doc-link-card href="/de/kochbuch/optimierter-ablauf-bitte-um-bewertung" title="Bewertungseinladung planen" new-tab="false" /]
[/doc-grid]
