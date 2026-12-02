---
# http://learn.getgrav.org/content/headers
title: "Newsletter"
module_subtitle: "Eine Aussendung vorbereiten, testen und für eine Zielgruppe einplanen"
slug: newsletter
routes:
    aliases:
        - /dokumentation/mailbeez/mb_newsletter
# menu: Newsletter Profi
date: 11-08-2011
published: true
publish_date: 11-08-2011
# unpublish_date: 11-08-2011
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
    tag: [pro,coupon]
module:
    code: 'mb_newsletter'
    category: [mailbeez]
    compatiblity: [comp_osc,comp_cre,comp_digi,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_32.png'
    pro: 'pro'
    cert: 'true'
    price: '179 EUR'
    title_en: 'Newsletter Advanced'
    teaser_en: 'The Newsletter Module for MailBeez, with Segmentation, Coupons and more'
    title_de: 'Newsletter Profi'
    teaser_de: 'Das Newsletter Module für MailBeez, mit Segmentierung, Gutscheinen und mehr'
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

Mit einem Newsletter erreichst du deine Abonnenten zu einem geplanten Termin. Dafür brauchst du das Newsletter-Modul und die Einwilligung der Empfänger. Prüfe die Nachricht vor der Planung mit einer Testmail.

[doc-example]
Deine Frühjahrskollektion erscheint am Freitag. Du kannst die Einladung schon heute schreiben und einstellen, wann MailBeez sie verschicken soll. Dafür brauchst du das Newsletter-Modul und eine Zielgruppe, der du diesen Newsletter schicken darfst. Öffne den Link zur Kollektion vor dem Planen einmal aus deiner eigenen Testmail.
[/doc-example]

## Newsletter vorbereiten

1. Öffne **Kampagnen → Newsletter → Neuer Newsletter**.
2. Wähle unter **Zielgruppe** die Empfänger und unter **Vorlage** das Ausgangslayout. Hast du mit einer Zielgruppe oder Vorlage begonnen, kann der Assistent den entsprechenden Schritt überspringen.
3. Prüfe unter **Details** den Versandzeitpunkt und gegebenenfalls den Gutschein. Über **Weiterarbeiten** gelangst du zur Bearbeitung der E-Mail.
4. Prüfe Absender, Betreff, Links und Inhalt. Kontrolliere Empfänger und Zeitplan, bevor du die Aussendung aktivierst.

Öffne bei einem geplanten Newsletter den [Kalender](/calendar) und prüfe den Versandtag. Nach dem Versand findest du die Zahlen zur Aussendung unter [Auswertung → MailBeez → Flows & Newsletter](/mailbeez-results/flows-newsletters).

Wie du die Empfänger auswählst und den Termin im Kalender prüfst, zeigt das Tutorial [Einen Newsletter für Freitag planen](/tutorials-und-rezepte/newsletter-planen).

Der Lernpfad [Einen Newsletter planen und auswerten](/tutorials-und-rezepte/newsletter-lernpfad) führt dich von der ersten Empfängerauswahl bis zum Vergleich zweier Ausgaben.

## Gutschein einrichten

Eine Newsletter-Ausgabe übernimmt die Gutscheinvorlage ihrer Sammlung. Wähle in der Ausgabe eine andere Vorlage, wenn du ein anderes Angebot machen möchtest.

Prüfe Code und Gültigkeit in der Vorschau der Ausgabe. Reguläre Anmeldebestätigungen enthalten keinen Gutschein. Für die Gutschein-E-Mail nach der Anmeldung gilt deren eigene Einstellung.
