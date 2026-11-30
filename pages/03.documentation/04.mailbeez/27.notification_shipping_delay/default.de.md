---
title: "Benachrichtigung bei Lieferverzug"
slug: notification_shipping_delay
template: docs
visible: true
published: true
module:
    code: notification_shipping_delay
    category: [mailbeez]
---

Welche Bestellungen haben sich verspätet? Wähle die Bestellstatus, an denen dein Shop den Lieferverzug erkennt. Lege fest, wie lange MailBeez bis zur ersten Nachricht wartet und in welchem Abstand weitere Erinnerungen folgen.

## Einen Kulanzgutschein beilegen

Standardmäßig enthält die erste Nachricht keinen Gutschein. Möchtest du dich mit einem Gutschein für die Geduld bedanken, wähle eine Gutscheinvorlage und gib an, wie viele Tage der Code gültig sein soll. Prüfe den Code in der Vorschau der ersten Nachricht. Setze in einer gespeicherten E-Mail-Vorlage `[[$coupon_code|escape]]` in die Bedingung `[[if !empty($coupon_code)]]…[[/if]]`.

MailBeez reserviert einen Code pro verspäteter Bestellung. Versucht MailBeez erneut, die Nachricht zu versenden, verwendet es denselben Code. Solange die Bestellung die Bedingungen erfüllt, folgen weitere Erinnerungen ohne zusätzlichen Gutschein.
