---
# http://learn.getgrav.org/content/headers
title: "Erstkauf fördern"
module_subtitle: "Registrierte Kunden ohne Bestellung zum ersten Kauf einladen"
slug: nopurchase_advanced
routes:
    aliases:
        - /dokumentation/mailbeez/nopurchace_advanced
# menu: Kunden ohne Kauf Profi
date: 07-10-2011
published: true
publish_date: 07-10-2011
# unpublish_date: 07-10-2011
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
    tag: [pro,coupon, "Zum ersten Kauf einladen"]
module:
    plans_position: after_guide
    mc_ready: true
    code: 'nopurchase_advanced'
    category: [mailbeez]
    compatiblity: [comp_cre,comp_zencart,comp_xtc,comp_xtcm2,comp_gambio,comp_saas]
    thumbnail: 'http://www.mailbeez.com/wp-content/uploads/downloads/thumbnails/2011/10/icon_321.png'
    pro: 'pro'
    cert: 'true'
    price: '179 EUR'
    title_de: 'Kunden ohne Kauf - Profi'
    teaser_de: 'Kontaktiere Kunden, welche noch keine Bestellung getätigt haben.'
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

Lade Kunden ein, die sich registriert, aber noch nicht bestellt haben. Die Einladungen enden, sobald der Kunde über sein Konto bestellt.

[doc-callout type="note" title="Einwilligung bei E-Mail-Werbung in Deutschland"]
Wer ein Kundenkonto anlegt, willigt damit allein noch nicht in Werbe-E-Mails ein. Hast du die Adresse bei der Registrierung erhalten und hat der Kunde noch nichts gekauft, greift die Bestandskundenausnahme für diesen Fall nicht. Versende die Einladung nur mit vorheriger ausdrücklicher Einwilligung in solche E-Mails. Mehr dazu im [MailBeez-Leitfaden zur E-Mail-Werbung](https://www.mailbeez.de/uber/rechtssicher-email-werbung-ohne-ausdruckliche-einwilligung-senden) und in [§ 7 UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html).
[/doc-callout]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Registrierte Kunden ohne Bestellung zum ersten Kauf einladen** und wähle [doc-options-icon /] **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Zeit zum Stöbern lassen**

- **Erste E-Mail: Wartezeit**<br>
  Zum Beispiel drei Tage.
- **Höchstalter für den Einstieg**<br>
  Wie weit MailBeez zurückblickt. Mit 14 Tagen kommen Konten aus der Vorwoche infrage, eines von vor einem Monat nicht.
[/doc-step]
[doc-step]
**Entscheiden, ob du nachfragst**

Wähle unter **Anzahl der E-Mails** eine oder zwei. Bei zwei legt **Wartezeit vor E-Mail 2** den Abstand fest, zum Beispiel sieben Tage nach der ersten E-Mail.
[/doc-step]
[doc-step]
**Warenkörbe der Warenkorberinnerung überlassen**

Nutzt du [Warenkorberinnerungen](/mailbeez/abandoned_cart_advanced), aktiviere **Leeren Warenkorb voraussetzen**. Kunden mit Artikeln im Warenkorb bekommen dann die Warenkorberinnerung, die auf das Produkt eingehen kann.
[/doc-step]
[/doc-steps]

<span id="mit-zwei-testkunden-pruefen"></span>

## Mit zwei Testkunden prüfen

[doc-example]
Lea und Sam haben sich am selben Tag registriert und diesen E-Mails zugestimmt. Beide haben noch nie bestellt. Leas Warenkorb ist leer. Sam hat eine Handmühle im Warenkorb gelassen.
[/doc-example]

1. Aktiviere hier **Leeren Warenkorb voraussetzen**. Lass im Flow **An offene Warenkörbe erinnern** die Option **Auf vorherige Bestellungen prüfen?** ausgeschaltet.
2. Starte beide Flows im [Simulationsmodus](/configbeez/config_simulation).
3. Nur Lea sollte die Einladung zum ersten Kauf bekommen. Nur Sam sollte **An offene Warenkörbe erinnern** bekommen, mit der Handmühle.

Leas E-Mail funktioniert auch ohne Produkt, etwa mit „Wie bereitest du deinen Kaffee zu? Wir helfen dir gerne bei der Auswahl.“

## Gutschein einrichten

Für einen [persönlichen Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) in der zweiten E-Mail wähle eine Vorlage unter **Gutschein Vorlage - Zweite Aktivierung**. Ohne Rabatt lässt du die Vorlage leer. Prüfe in der Vorschau, ob Code und Ablaufdatum gut zu finden sind.

Für frühere Käufer, die lange nicht zurückgekommen sind, gibt es [Inaktive Kunden zurückgewinnen](/mailbeez/winback_advanced).

Übe das in der Academy: [Zum ersten Einkauf einladen](https://academy.mailbeez.com/de/courses/encourage-a-first-order).
