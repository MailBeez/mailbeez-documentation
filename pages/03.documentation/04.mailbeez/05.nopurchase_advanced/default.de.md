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

Mit diesem Flow kannst du Kunden nach der Registrierung Hilfe bei der ersten Bestellung anbieten. Sobald ein Kunde über sein Konto bestellt, enden die Einladungen.

Du entscheidest, ob es bei dieser Nachricht bleibt. Hat der Kunde weiterhin nichts bestellt, kannst du noch einmal nachfragen.

Wenn du dem Kunden einen Rabatt auf den ersten Einkauf anbieten möchtest, kannst du in jeder dieser Nachrichten einen [persönlichen Gutschein](/tutorials/erstellen-von-vorlagen-gutscheinen#personalisierte-gutscheine) mitschicken. Sobald der Kunde über sein Konto bestellt, bekommt er keine weiteren Einladungen aus dieser Serie.

[doc-example]
Stelle dir vor, du betreibst einen Weinshop. Ein Kunde legt ein Konto an, bestellt aber erst einmal nichts. Vielleicht ist er sich bei der Auswahl unsicher. Mit **Erstkauf fördern** kannst du ihm ein paar Tage nach der Registrierung automatisch eine E-Mail schicken und deine Hilfe anbieten. Du könntest zum Beispiel fragen: „Suchst du einen Wein für einen bestimmten Anlass? Schreibe mir gern, dann empfehle ich dir etwas Passendes.“
[/doc-example]

[doc-callout type="note" title="Einwilligung bei E-Mail-Werbung in Deutschland"]
Wer ein Kundenkonto anlegt, willigt damit allein noch nicht in Werbe-E-Mails ein. Hast du die Adresse bei der Registrierung erhalten und hat der Kunde noch nichts gekauft, greift die Bestandskundenausnahme für diesen Fall nicht. Versende die Einladung nur mit vorheriger ausdrücklicher Einwilligung in solche E-Mails. Mehr dazu im [MailBeez-Leitfaden zur E-Mail-Werbung](https://www.mailbeez.de/uber/rechtssicher-email-werbung-ohne-ausdruckliche-einwilligung-senden) und in [§ 7 UWG](https://www.gesetze-im-internet.de/uwg_2004/__7.html).
[/doc-callout]

## Flow einrichten

Öffne **Kampagnen → Automatisierung → MailBeez Flows → Zum ersten Kauf einladen** und wähle **Optionen → Konfigurieren**.

[doc-steps]
[doc-step]
**Zeit für die erste Einladung lassen**

Möchtest du dem Kunden drei Tage zum Stöbern lassen, trage unter **Erste E-Mail: Wartezeit** drei Tage ein. Über **Höchstalter für den Einstieg** entscheidest du, welche älteren Konten noch eine erste Einladung bekommen können. Wählst du 14 Tage, kommt ein Konto aus der Vorwoche infrage. Ein vor einem Monat eröffnetes Konto bleibt außen vor.
[/doc-step]
[doc-step]
**Entscheiden, ob du noch einmal schreiben möchtest**

Für eine einzelne Einladung wählst du unter **Anzahl der E-Mails** eine Nachricht. Möchtest du später noch einmal nachfragen, wähle beispielsweise zwei. Stellst du **Wartezeit vor E-Mail 2** auf sieben Tage, kann die zweite Einladung frühestens eine Woche nach dem Versand der ersten folgen.
[/doc-step]
[doc-step]
**Kunden mit gefülltem Warenkorb berücksichtigen**

Nutzt du bereits [Warenkorberinnerungen](/mailbeez/abandoned_cart_advanced), aktiviere **Leeren Warenkorb voraussetzen**. Liegen bereits Flaschen im Warenkorb, überspringt MailBeez die allgemeine Einladung. Deine Warenkorberinnerung kann dann auf genau diese Auswahl eingehen.
[/doc-step]
[/doc-steps]

## Gutschein einrichten

Soll die zweite E-Mail einen Rabatt enthalten, lege eine Gutscheinvorlage an und wähle sie unter **Gutschein Vorlage - Zweite Aktivierung** aus. Für eine Einladung ohne Rabatt lässt du die Vorlage im betreffenden Schritt leer. Öffne die Vorschau der E-Mail mit dem Gutschein. Findet der Kunde den Code und das Ablaufdatum auf einen Blick?

[Prüfe den ersten Lauf im Testshop](/quickstart/step-3-set-forget#den-ersten-lauf-pruefen) mit zwei passenden Testkonten im gewählten Zeitraum. Das Konto ohne Bestellung sollte in der Auswahl erscheinen. Das Konto mit einer Bestellung sollte fehlen.

Möchtest du jemandem schreiben, der schon bei dir gekauft hat und lange nicht zurückgekommen ist? Dafür gibt es den Flow [Inaktive Kunden zurückgewinnen](/mailbeez/winback_advanced).
