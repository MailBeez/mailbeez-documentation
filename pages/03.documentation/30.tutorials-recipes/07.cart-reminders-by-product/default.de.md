---
title: "Warenkorberinnerungen nach Produkt gestalten"
slug: warenkorberinnerungen-nach-produkt
template: docs
visible: true
published: true
taxonomy:
    category: [docs]
---

Schicke je nach Artikel im Warenkorb eine andere Warenkorberinnerung.

**Voraussetzung:** ein selbst gehosteter Shop mit der Zielgruppenquelle **Verlassene Warenkörbe**. In der gehosteten Version ist diese Quelle derzeit ausgeblendet. Für eine gemeinsame Erinnerung mit den Artikeln aus dem jeweiligen Warenkorb verwende die [Warenkorberinnerung](/mailbeez/abandoned_cart_advanced).

[doc-example]
Bei einem Wasserfilter hilft ein Hinweis auf die passenden Maschinen. Bei Kaffeebohnen ist der Röstgrad interessanter. Jeder Warenkorb bekommt seine eigene E-Mail.
[/doc-example]

## Zwei Zielgruppen anlegen

[doc-steps]
[doc-step]
**Warenkörbe mit dem Wasserfilter**

Öffne [Kontakte → Listen und Segmente](/contacts/lists-segments), wähle **Neue Zielgruppe** und dann **Verlassene Warenkörbe**. Nenne sie „Warenkorb mit Wasserfilter“ und speichere. Öffne **Segmentierung konfigurieren**, wähle unter **Produkte - im Warenkorb** den Filter aus und speichere.
[/doc-step]
[doc-step]
**Warenkörbe mit Espressobohnen**

Lege eine zweite Zielgruppe mit **Verlassene Warenkörbe** an. Wähle unter **Produkte - im Warenkorb** deinen Hausespresso und unter **Produkte - darf nicht im Warenkorb sein** den Wasserfilter. Wer beides im Warenkorb hat, bekommt nur die Filter-E-Mail.
[/doc-step]
[doc-step]
**Eine E-Mail pro Zielgruppe**

Öffne **Kampagnen → Automatisierung → Eigene Flows → Neue Automation** und wähle die Filter-Zielgruppe. Erkläre in der E-Mail, wo man die Modellnummer der Maschine findet, und verlinke die passenden Modelle. Lege eine zweite Automation für die Espresso-Zielgruppe an, etwa mit „Wie dunkel ist unser Hausespresso geröstet?“ und einem Link zum Geschmacksprofil.
[/doc-step]
[/doc-steps]

## Prüfen, wer welche E-Mail bekommt

Teste mit gespeicherten Warenkörben von Testkonten.

| Im Warenkorb | Filter-E-Mail | Espresso-E-Mail |
| --- | --- | --- |
| Nur Wasserfilter | Ja | Nein |
| Nur Bohnen | Nein | Ja |
| Beides | Ja | Nein |
| Keins von beiden | Nein | Nein |

## Gut zu wissen

- Prüfe, ob die [vorgefertigte Warenkorberinnerung](/mailbeez/abandoned_cart_advanced) dieselben Kunden anschreiben würde.
- In Modified Shop kann die Warenkorbregel einen Artikel übersehen, dessen Produktnummer eine reine mehrstellige Zahl ist. Teste mit deinen echten Artikeln. Fehlt ein erwarteter Warenkorb, lass den Flow inaktiv.
