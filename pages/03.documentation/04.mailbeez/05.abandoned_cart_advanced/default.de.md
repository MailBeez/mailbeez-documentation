---
# http://learn.getgrav.org/content/headers
title: "Warenkorberinnerung"
module_subtitle: "An offene Warenkörbe erinnern"
slug: abandoned_cart_advanced
date: 20-02-2018
published: true
publish_date: 20-02-2018
template: docs
visible: true
summary:
    enabled: true
    format: short
    size: 128
taxonomy:
    migration_status: done
    category: [docs]
    tag: [pro,coupon, "An offene Warenkörbe erinnern"]
module:
    plans_position: after_guide
    mc_ready: true
    code: abandoned_cart_advanced
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio]
    thumbnail: ''
    pro: 'pro'
    cert: 'true'
    price: '179 EUR'
    title_de: 'Verlassene Warenkoerbe - Profi'
    teaser_de: ''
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

MailBeez erinnert Kunden an Artikel in ihrem gespeicherten Warenkorb. Jede Erinnerungsstufe hat eine Vorlage, MailBeez fügt die Artikel des jeweiligen Kunden ein.

**Voraussetzung:** ein Kundenkonto mit E-Mail-Adresse und gespeichertem Warenkorb.

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → An offene Warenkörbe erinnern** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Passende Warenkörbe auswählen**

- **Erste E-Mail: Wartezeit**<br>
  Zum Beispiel zwei Tage.
- **Höchstalter für den Einstieg**<br>
  Wie alt ein Warenkorb beim Einstieg sein darf.
- **Auf vorherige Bestellungen prüfen?**<br>
  Aktivieren, um nur bisherige Käufer anzuschreiben.
[/doc-step]
[doc-step]
**Abstand zwischen den Nachrichten festlegen**

Wähle unter **Anzahl der E-Mails** eine oder mehrere E-Mails. Für eine Folge-E-Mail trage unter **Wartezeit vor E-Mail 2** zum Beispiel drei Tage ein. Eine wiederkehrende Erinnerung hat eigene Einstellungen für Wartezeit und Abstand.

Die erste E-Mail ist am besten eine einfache Erinnerung. Für einen [Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) in der zweiten wähle **Gutschein Vorlage - Zweite Erinnerung**.
[/doc-step]
[doc-step]
**Den Weg zurück in den Shop prüfen**

Nutze ein angemeldetes Testkonto mit passendem Warenkorb. Prüfe, ob die E-Mail dieselben Artikel zeigt, und folge dem Link zurück in den Shop.
[/doc-step]
[/doc-steps]

Bevor du den Flow einschaltest, [prüfe den ersten Lauf](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen).

## Gut zu wissen

- Nutzt du auch [Erstkauf fördern](/mailbeez/nopurchase_advanced), aktiviere dort **Leeren Warenkorb voraussetzen**. Jeder Kunde bekommt dann nur eine der beiden E-Mails. Dort siehst du auch, wie du [beide gemeinsam testest](/mailbeez/nopurchase_advanced#mit-zwei-testkunden-pruefen).
- Für unterschiedliche Texte je nach Produkt siehe [Warenkorberinnerungen nach Produkt gestalten](/tutorials-und-rezepte/warenkorberinnerungen-nach-produkt).

## Gutschein einrichten

Wähle den Gutschein nur in der Stufe, die den Rabatt anbietet, und prüfe beide E-Mails in der Vorschau.
