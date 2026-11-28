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

Wählen Sie die Bestellstatus, die einen Lieferverzug kennzeichnen. Legen Sie die Wartezeit bis zur ersten Nachricht und den Abstand zwischen weiteren Erinnerungen fest.

## Einen Kulanzgutschein beilegen

Standardmäßig enthält die erste Nachricht keinen Gutschein. Wenn Sie einen beilegen möchten, wählen Sie eine Gutscheinvorlage und die Gültigkeit in Tagen. Prüfen Sie den Code in der Vorschau der ersten Nachricht. In einer gespeicherten E-Mail-Vorlage setzen Sie `[[$coupon_code|escape]]` in die Bedingung `[[if !empty($coupon_code)]]…[[/if]]`.

MailBeez reserviert einen Code pro verspäteter Bestellung. Ein erneuter Versuch verwendet dieselbe Reservierung. Solange die Bestellung die Bedingungen erfüllt, folgen weitere Erinnerungen ohne zusätzlichen Gutschein.
