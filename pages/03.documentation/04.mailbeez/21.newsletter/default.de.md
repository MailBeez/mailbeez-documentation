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

Für jeden Newsletter legst du fest, wer ihn bekommt und wann MailBeez ihn verschickt.

## Empfänger wählen

MailBeez unterscheidet zwei Gruppen.

- **Kunden**<br>
  Kontakte mit einem Kundenkonto in deinem Shop, auch wenn sie noch nichts bestellt haben.
- **Interessenten**<br>
  Kontakte ohne Kundenkonto, zum Beispiel Besucher, die deinen Newsletter abonniert haben.

Wähle unter [Kontakte → Listen und Segmente](/contacts/lists-segments) die passende Quelle.

| Du möchtest … | Quelle |
| --- | --- |
| nur Kunden mit aktivem Newsletter-Abo erreichen | Kunden mit Newsletter-Abo |
| bisherigen Käufern ein passendes Angebot schicken | Alle Kunden im Shop, eingegrenzt auf Kunden mit mindestens einem Kauf |
| Kontakten ohne Kundenkonto ein Willkommensangebot schicken | Interessenten, eingegrenzt auf bestätigte Anmeldungen |

[doc-example]
Am Freitag erscheint deine Frühjahrskollektion. Kunden, die bei dir eine Regenjacke gekauft haben, zeigst du die neuen Farben dieses Modells. Interessenten mit bestätigter Anmeldung schickst du in einer eigenen Ausgabe einen Willkommensgutschein.
[/doc-example]

## Newsletter vorbereiten

1. Öffne **Kampagnen → Newsletter → Neuer Newsletter**.
2. Wähle unter **Zielgruppe** die Empfänger.
3. Wähle unter **Vorlage** das Ausgangslayout. Hast du mit einer Zielgruppe oder Vorlage begonnen, überspringt der Assistent diesen Schritt.
4. Prüfe unter **Details** den Versandzeitpunkt und gegebenenfalls den Gutschein. Über **Weiterarbeiten** gelangst du zur Bearbeitung der E-Mail.
5. Schicke dir eine Testmail. Prüfe Absender, Betreff, Links und Inhalt.
6. Kontrolliere Empfängerliste und Versandtermin und aktiviere dann die Aussendung.

## Nach der Planung

- Prüfe den Versandtag im [Kalender](/calendar).
- Nach dem Versand findest du die Zahlen unter [Auswertung → MailBeez → Flows & Newsletter](/mailbeez-results/flows-newsletters).

## Gutschein einrichten

Wähle eine Gutscheinvorlage, damit jeder Empfänger seinen eigenen persönlichen Gutschein erhält.

Übe das in der Academy: [Einen saisonalen Newsletter planen](https://academy.mailbeez.com/de/courses/send-a-seasonal-newsletter).

## Gut zu wissen

- In Deutschland darfst du Käufer auch ohne Newsletter-Anmeldung auf eigene ähnliche Waren oder Dienstleistungen hinweisen. Dafür musst du ihre E-Mail-Adresse beim Verkauf erhalten haben. Schließe Kunden aus, die der Werbung widersprochen haben. Weise schon bei der Erhebung der Adresse und in jeder Werbe-E-Mail darauf hin, dass Kunden jederzeit widersprechen können und dafür höchstens die Übermittlungskosten nach dem Basistarif anfallen. [§ 7 Abs. 3 UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html)

Eine vollständige Anleitung findest du im Tutorial [Einen Newsletter für Freitag planen](/tutorials-und-rezepte/newsletter-planen).
