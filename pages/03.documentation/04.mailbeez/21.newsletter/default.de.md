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

Für jeden Newsletter legst du fest, wer ihn bekommt und wann MailBeez ihn verschickt. MailBeez führt Kunden und Interessenten in getrennten Empfängerlisten. So kannst du jeder Gruppe ein anderes Angebot schicken.

## Kunden und Interessenten gezielt anschreiben

Als **Kunden** führt MailBeez alle Kontakte mit einem Kundenkonto in deinem Shop, auch wenn sie noch nichts bestellt haben. **Interessenten** sind Kontakte, deren E-Mail-Adresse du kennst und die noch kein Kundenkonto haben. Dazu gehören zum Beispiel Besucher, die beim Stöbern deinen Newsletter abonnieren.

Für einen Newsletter an bisherige Käufer wählst du unter [Kontakte → Listen und Segmente](/contacts/lists-segments) die Quelle **Alle Kunden im Shop**. Grenze die Liste auf Kunden mit mindestens einem Kauf ein und wähle für die Aussendung diejenigen aus, zu deren Einkauf dein Angebot passt.

In Deutschland kannst du diese Kunden auch ohne Newsletter-Anmeldung per E-Mail auf eigene ähnliche Waren oder Dienstleistungen hinweisen. Dafür musst du ihre E-Mail-Adresse beim Verkauf erhalten haben. Schließe Kunden aus, die der Werbung widersprochen haben. Weise schon bei der Erhebung der Adresse und in jeder Werbe-E-Mail klar darauf hin, dass Kunden jederzeit widersprechen können und dafür höchstens die Übermittlungskosten nach dem Basistarif anfallen. [§ 7 Abs. 3 UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html)

Für eine Ausgabe, die nur an Kunden mit aktivem Newsletter-Abo gehen soll, wählst du **Kunden mit Newsletter-Abo**. Für ein Willkommensangebot an Kontakte ohne Kundenkonto wählst du **Interessenten** und grenzt die Liste auf bestätigte Newsletter-Anmeldungen ein.

[doc-example]
Am Freitag erscheint deine Frühjahrskollektion. Kunden, die bei dir eine Regenjacke gekauft haben, zeigst du die neuen Farben dieses Modells. Interessenten mit bestätigter Newsletter-Anmeldung schickst du in einer eigenen Ausgabe einen Willkommensgutschein für ihre erste Bestellung.
[/doc-example]

## Newsletter vorbereiten

1. Öffne **Kampagnen → Newsletter → Neuer Newsletter**.
2. Wähle unter **Zielgruppe** die Empfänger und unter **Vorlage** das Ausgangslayout. Hast du mit einer Zielgruppe oder Vorlage begonnen, kann der Assistent den entsprechenden Schritt überspringen.
3. Prüfe unter **Details** den Versandzeitpunkt und gegebenenfalls den Gutschein. Über **Weiterarbeiten** gelangst du zur Bearbeitung der E-Mail.
4. Schicke dir eine Testmail und prüfe Absender, Betreff, Links und Inhalt. Kontrolliere Empfängerliste und Versandtermin, bevor du die Aussendung aktivierst.

Öffne bei einem geplanten Newsletter den [Kalender](/calendar) und prüfe den Versandtag. Nach dem Versand findest du die Zahlen zur Aussendung unter [Auswertung → MailBeez → Flows & Newsletter](/mailbeez-results/flows-newsletters).

Wie du die Empfänger auswählst und den Termin im Kalender prüfst, zeigt das Tutorial [Einen Newsletter für Freitag planen](/tutorials-und-rezepte/newsletter-planen).

## Gutschein einrichten

Wähle die gewünschte Gutscheinvorlage, damit MailBeez für jeden Empfänger automatisch einen persönlichen Gutschein erstellt.
