---
# http://learn.getgrav.org/content/headers
title: "Rechnungsnummer"
module_subtitle: "Rechnungsnummern in E-Mails einfügen"
slug: filter_add_invoicenumber_xtcm
date: 19-06-2017
published: true
publish_date: 19-06-2017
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
    tag: [pro, "Rechnungsnummern in E-Mails einfügen"]
module:
    code: 'filter_add_invoicenumber_xtcm'
    category: [filterbeez]
    compatiblity: [comp_xtcm2]
    pro: 'pro'
    cert: 'true'      


---

Ist das Rechnungsnummernmodul in deinem Shop aktiv, kannst du die Rechnungsnummer und das Rechnungsdatum in Bestell-E-Mails einfügen. So können Kunden die Nachricht ihrem Beleg zuordnen.

## Die E-Mail mit dem Beleg abgleichen

Öffne **System → Erweiterungen → Zusatzmodule → Kundendaten und Inhalte** und wähle **Rechnungsnummern in E-Mails einfügen**.

Verwende in der Vorlage `$data.order.invoice_number` für die Nummer und `$data.order.invoice_date` für das Datum. Die Rechnung erstellt dein Shop. Das Zusatzmodul liest die Angaben zur Bestellung aus.

Vergleiche eine Testnachricht zu einer bereits abgerechneten Bestellung mit dem Beleg. Prüfe den Beleg, bevor du den Käufer darauf verweist.

| Du siehst | Weil |
| --- | --- |
| Eine Beispielnummer | Es ist eine Vorlagenvorschau. |
| `n/a` | Der Bestelldatensatz fehlt. |
| Nichts | Die Bestellung ist noch nicht abgerechnet. |
